<?php
/* The homepage JSON-LD it starts with. Edit it in Admin → Homepage → Search engines. */
if(!defined("FK_ROOT")){ http_response_code(404); exit; }
return '{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": "https://aceultrapremium.sale/#website",
      "url": "https://aceultrapremium.sale/",
      "name": "Ace Ultra Premium Official Store | Gen 5, Gen 6 & 2G Disposables",
      "description": "Shop authentic Ace Ultra Premium 2G disposables, Mini 2G Gen 5 Gold Edition, FIFA World Champions Gen 6 Trophy packs, and verified lab-tested flavors with fast US shipping."
    },
    {
      "@type": "OnlineStore",
      "@id": "https://aceultrapremium.sale/#store",
      "name": "Ace Ultra Premium Official",
      "alternateName": [
        "Ace Ultra",
        "AceUltra",
        "AceUltraPremium",
        "Ace Cart",
        "Ace Carts",
        "Ace Karts",
        "Ace Yart",
        "Aces Disposable",
        "Gold Ace",
        "Ace of Spades Ultra Premium"
      ],
      "url": "https://aceultrapremium.sale/",
      "email": "sales@aceultrapremium.sale",
      "hasMerchantReturnPolicy": {
        "@type": "MerchantReturnPolicy",
        "applicableCountry": "US",
        "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow",
        "merchantReturnDays": 14,
        "returnMethod": "https://schema.org/ReturnByMail",
        "returnFees": "https://schema.org/FreeReturn",
        "merchantReturnLink": "https://aceultrapremium.sale/shipping-returns"
      },
      "hasShippingService": [
        {
          "@type": "ShippingService",
          "name": "Regular Tracked Odor-Proof Shipping",
          "shippingConditions": {
            "@type": "ShippingConditions",
            "shippingDestination": {
              "@type": "DefinedRegion",
              "addressCountry": "US"
            },
            "shippingRate": {
              "@type": "MonetaryAmount",
              "value": 20,
              "currency": "USD"
            }
          }
        },
        {
          "@type": "ShippingService",
          "name": "Priority Express Air Shipping",
          "shippingConditions": {
            "@type": "ShippingConditions",
            "shippingDestination": {
              "@type": "DefinedRegion",
              "addressCountry": "US"
            },
            "shippingRate": {
              "@type": "MonetaryAmount",
              "value": 45,
              "currency": "USD"
            }
          }
        }
      ]
    },
    {
      "@type": "ItemList",
      "@id": "https://aceultrapremium.sale/#products",
      "name": "Ace Ultra Premium Featured Lineup",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@type": "Product",
            "name": "Ace Ultra Premium World Champions Collection (2 x Mini 2G Gen 6)",
            "url": "https://aceultrapremium.sale/editions",
            "description": "Limited edition FIFA World Cup Ace collector box featuring a golden soccer-ball trophy holding two Mini 2G Gen 6 USB-C rechargeable devices (4G total) with NFC verification.",
            "brand": {
              "@type": "Brand",
              "name": "Ace Ultra Premium"
            },
            "offers": {
              "@type": "Offer",
              "url": "https://aceultrapremium.sale/",
              "priceCurrency": "USD",
              "price": "65.00",
              "availability": "https://schema.org/InStock",
              "itemCondition": "https://schema.org/NewCondition"
            }
          }
        },
        {
          "@type": "ListItem",
          "position": 2,
          "item": {
            "@type": "Product",
            "name": "Ace Ultra Premium Mini 2G Gen 5 (Signature Gold Edition)",
            "url": "https://aceultrapremium.sale/editions",
            "description": "Authentic 2-gram Signature Gold Ace Ultra Premium Gen 5 disposable featuring quad-core ceramic heating, 350mAh USB-C battery, and Signature Banana Taffy, Ultra Berry, and True Tier strains.",
            "brand": {
              "@type": "Brand",
              "name": "Ace Ultra Premium"
            },
            "offers": {
              "@type": "Offer",
              "url": "https://aceultrapremium.sale/",
              "priceCurrency": "USD",
              "price": "35.00",
              "availability": "https://schema.org/InStock",
              "itemCondition": "https://schema.org/NewCondition"
            }
          }
        },
        {
          "@type": "ListItem",
          "position": 3,
          "item": {
            "@type": "Product",
            "name": "Ace Ultra Premium Orange Edition 2G Disposable",
            "url": "https://aceultrapremium.sale/flavors",
            "description": "Limited seasonal Orange Aces 2G disposable loaded with high-terpene liquid diamond sauce and verified authenticity packaging.",
            "brand": {
              "@type": "Brand",
              "name": "Ace Ultra Premium"
            },
            "offers": {
              "@type": "Offer",
              "url": "https://aceultrapremium.sale/",
              "priceCurrency": "USD",
              "price": "35.00",
              "availability": "https://schema.org/InStock",
              "itemCondition": "https://schema.org/NewCondition"
            }
          }
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://aceultrapremium.sale/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is Ace Ultra Premium?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ace Ultra Premium is a 2-gram rechargeable live resin and liquid diamond disposable vape line featuring Signature Gold Gen 5 hardware, the Gen 6 World Champions Trophy edition, quad-core ceramic coils, and embedded NFC verification."
          }
        },
        {
          "@type": "Question",
          "name": "What is the newest Ace Ultra Premium edition?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The newest Ace Ultra Premium release is the World Champions Collection (FIFA World Cup Ace), which houses two Mini 2G Gen 6 devices (4G total) inside a golden soccer-ball trophy case with four new World Edition flavors and tap-to-verify NFC."
          }
        },
        {
          "@type": "Question",
          "name": "Is the Ace Muha disposable real or fake?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Any dual-branded Ace Ultra x Muha Meds disposable is counterfeit. Neither Ace Ultra Premium nor Muha Meds has released an official dual-chamber collab; those empty shells are produced by third-party clone factories."
          }
        },
        {
          "@type": "Question",
          "name": "What color is the Ace Ultra Premium light when charged?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "On genuine Ace Ultra Premium USB-C hardware, the bottom LED glows solid while actively charging and automatically turns off (or switches to solid green/white on select Gen 5/6 boards) when the 350mAh battery reaches 100%."
          }
        }
      ]
    }
  ]
}';
