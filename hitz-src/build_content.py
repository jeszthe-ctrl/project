#!/usr/bin/env python3
"""Build the site's page content from the SEO content batches.

Reads hitz-src/content/*.md and writes hitz/content/:
  index.json      meta for every page (title, description, hero, schema, table of contents)
  <key>.html      the page body, one file per page

Builder notes in the source (SEO settings, keyword research, "paste into" headings,
form specifications) are never written to the site. Page copy is kept word for word.

Run:  python3 hitz-src/build_content.py      (needs: pip install markdown)
"""
import json, re, html, pathlib, sys
import markdown

ROOT = pathlib.Path(__file__).resolve().parent
SRC = sorted((ROOT / 'content').glob('batch*.md'))
OUT = ROOT.parent / 'hitz' / 'content'

PAGE_KEYS = {'/': 'home'}            # everything else: path without the slash

def inline(md):
    """Render one line of markdown without a wrapping <p>."""
    out = markdown.markdown(md.strip(), extensions=['sane_lists'])
    return re.sub(r'^<p>(.*)</p>$', r'\1', out, flags=re.S)

def fix_lists(text):
    """Source nests lists with 2 spaces; Python-Markdown needs 4."""
    out = []
    for line in text.split('\n'):
        m = re.match(r'^( +)([*+-]|\d+\.)\s', line)
        if m:
            n = len(m.group(1))
            line = ' ' * (n * 2 if n < 4 else n) + line[n:]
        out.append(line)
    return '\n'.join(out)

def cut(text, pattern, flags=re.M | re.S):
    m = re.search(pattern, text, flags)
    return (text[:m.start()] + text[m.end():], m) if m else (text, None)

def parse_section(raw):
    meta = {}
    head = re.match(r'# (PAGE|BLOG) (\d+): (.*)', raw)
    meta['kind'] = 'blog' if head.group(1) == 'BLOG' else 'page'
    meta['num'] = int(head.group(2))
    body = raw[head.end():]

    # --- SEO settings block
    seo = re.search(r'^### Page SEO Settings.*?\n(.*?)\n---', body, re.M | re.S)
    fields = dict(re.findall(r'^\* \*\*(.+?)(?: \(\d+ chars\))?:\*\* `?(.*?)`?$', seo.group(1), re.M))
    meta['path'] = fields['URL Slug'].strip('`').strip()
    meta['canonical'] = fields['Canonical URL']
    meta['title'] = fields['SEO Title']
    meta['description'] = fields['SEO Description']
    body = body[:seo.start()] + body[seo.end():]

    # --- JSON-LD block (validated)
    sch = re.search(r'^### [^\n]*JSON-LD Schema[^\n]*\n```html\n<script type="application/ld\+json">\n(.*?)\n</script>\n```', body, re.M | re.S)
    meta['schema'] = json.loads(sch.group(1))
    body = body[:sch.start()] + body[sch.end():]

    # --- builder-only sections
    body, _ = cut(body, r'^## HERO SECTION \(Above the Fold\)\n')
    body, form = cut(body, r'^## Contact Form Fields Specification.*?(?=^## |\Z)')
    meta['contact_form'] = bool(form)

    # --- announcement bar
    body, ann = cut(body, r'^\*\*Announcement Bar:\*\*\n> (.*?)\n', re.M)
    if ann: meta['announcement'] = re.sub(r'\*\*', '', ann.group(1)).strip()

    # --- H1
    h1 = re.search(r'^# (.+)$', body, re.M)
    meta['h1'] = h1.group(1).strip()
    body = body[h1.end():]

    # --- hero area = everything before the first --- separator
    parts = re.split(r'^---\s*$', body, maxsplit=1, flags=re.M)
    hero, rest = parts[0], (parts[1] if len(parts) > 1 else '')

    hero, q = cut(hero, r'^> \*\*(Quick Answer[^*]*)\*\*\n((?:> .*\n?)+)', re.M)
    if q:
        meta['quick_title'] = q.group(1).strip()
        meta['quick'] = inline(re.sub(r'^> ', '', q.group(2), flags=re.M))

    hero, c = cut(hero, r'^\*\*Primary Hero CTAs:\*\*\n((?:\* .*\n?)+)', re.M)
    if c:
        meta['ctas'] = [{'label': l.strip(), 'href': u} for l, u in re.findall(r'\[(.+?)\]\((.+?)\)', c.group(1))]

    hero, k = cut(hero, r'^\*\*([^*\n]*KPI Strip):\*\*\n(\|.*\n\|.*\n\|.*\n?)', re.M)
    if k:
        rows = [[x.strip() for x in r.strip().strip('|').split('|')] for r in k.group(2).strip().split('\n')]
        meta['kpis'] = [{'title': inline(t), 'sub': inline(s)} for t, s in zip(rows[0], rows[2])]

    intro = hero.strip()
    meta['intro'] = markdown.markdown(fix_lists(intro), extensions=['tables', 'sane_lists']) if intro else ''

    # KPI strips can also sit right after the first separator (about, shipping, privacy pages)
    m = re.match(r'\s*\*\*([^*\n]*KPI Strip):\*\*\n(\|.*\n\|.*\n\|.*\n?)\s*(?:---\s*\n)?', rest)
    if m and 'kpis' not in meta:
        rows = [[x.strip() for x in r.strip().strip('|').split('|')] for r in m.group(2).strip().split('\n')]
        meta['kpis'] = [{'title': inline(t), 'sub': inline(s)} for t, s in zip(rows[0], rows[2])]
        rest = rest[m.end():]

    # --- body
    md = markdown.Markdown(extensions=['tables', 'sane_lists', 'toc'],
                           extension_configs={'toc': {'toc_depth': '2-3'}})
    out = md.convert(fix_lists(rest.strip()))
    meta['toc'] = [{'id': t['id'], 'name': html.unescape(t['name'])} for t in md.toc_tokens]

    out = re.sub(r'\s*<hr\s*/?>\s*', '\n', out)
    # wide tables scroll sideways on phones
    out = re.sub(r'<table>', '<div class="tbl"><table>', out)
    out = re.sub(r'</table>', '</table></div>', out)
    # e-mail addresses in code become links
    out = re.sub(r'<code>([\w.+-]+@[\w-]+\.[\w.]+)</code>', r'<a class="mail" href="mailto:\1"><code>\1</code></a>', out)
    # each H2 starts a section band
    chunks = re.split(r'(?=<h2[ >])', out)
    out = ''.join(f'<section class="blk">{c.strip()}</section>\n' for c in chunks if c.strip())
    meta['body'] = out

    if meta['kind'] == 'blog':
        art = next((g for g in meta['schema'].get('@graph', []) if g.get('@type') in ('Article', 'BlogPosting')), {})
        meta['date'] = art.get('datePublished', '')
        meta['modified'] = art.get('dateModified', meta['date'])
        words = len(re.sub(r'<[^>]+>', ' ', out).split()) + len(re.sub(r'<[^>]+>', ' ', meta.get('intro', '')).split())
        meta['minutes'] = max(1, round(words / 230))
    return meta

def main():
    OUT.mkdir(parents=True, exist_ok=True)
    index = {}
    for f in SRC:
        text = f.read_text(encoding='utf-8')
        for raw in re.split(r'(?=^# (?:PAGE|BLOG) \d+:)', text, flags=re.M)[1:]:
            raw = re.sub(r'\n---\s*$', '\n', raw.rstrip()) + '\n'
            m = parse_section(raw)
            key = PAGE_KEYS.get(m['path'], m['path'].strip('/'))
            body = m.pop('body')
            (OUT / (key.replace('/', '__') + '.html')).write_text(body, encoding='utf-8')
            index[key] = m
            print(f"{m['kind']:4} {key:55} toc={len(m['toc']):2} kpis={len(m.get('kpis', [])):1} ctas={len(m.get('ctas', [])):1} body={len(body)//1024}KB")
    (OUT / 'index.json').write_text(json.dumps(index, ensure_ascii=False, separators=(',', ':')), encoding='utf-8')
    for name, body in [('.htaccess', '<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Order deny,allow\n  Deny from all\n</IfModule>\n'), ('index.html', '')]:
        (OUT / name).write_text(body)
    print(len(index), 'pages written to', OUT)

if __name__ == '__main__':
    sys.exit(main())
