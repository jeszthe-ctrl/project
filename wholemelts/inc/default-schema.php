<?php
/* The homepage JSON-LD it starts with. Edit it in Admin → Homepage → Search engines. */
if(!defined("FK_ROOT")){ http_response_code(404); exit; }
return '{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": "https://wholemelts.online/#website",
      "url": "https://wholemelts.online/",
      "name": "Whole Melt Extracts Official Store | Dual Chamber, V6, V7 & 2G Disposables",
      "description": "Shop authentic Whole Melt Extracts 2G disposables, Whole Melt Dual Chamber switch vapes, V6, V7, Phase 5, and Winter Edition wax jars with fast US shipping."
    },
    {
      "@type": "OnlineStore",
      "@id": "https://wholemelts.online/#store",
      "name": "Whole Melt Extracts Official",
      "alternateName": [
        "Whole Melts",
        "Whole Melt",
        "WholeMelts",
        "WholeMelt",
        "WM Extracts",
        "Whole Meltz",
        "Whole Melt Yart"
      ],
      "url": "https://wholemelts.online/",
      "email": "sales@wholemelts.online",
      "hasMerchantReturnPolicy": {
        "@type": "MerchantReturnPolicy",
        "applicableCountry": "US",
        "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow",
        "merchantReturnDays": 14,
        "returnMethod": "https://schema.org/ReturnByMail",
        "returnFees": "https://schema.org/FreeReturn",
        "merchantReturnLink": "https://wholemelts.online/shipping-returns"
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
      "@id": "https://wholemelts.online/#products",
      "name": "Whole Melt Extracts Featured Lineup",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@type": "Product",
            "name": "Whole Melt Dual Chamber 2G Disposable",
            "url": "https://wholemelts.online/editions",
            "description": "Authentic 2-gram dual-chamber switchable live diamond disposable featuring two isolated 1G tanks, USB-C charging, and dual-fire flavor blending.",
            "brand": {
              "@type": "Brand",
              "name": "Whole Melt Extracts"
            },
            "offers": {
              "@type": "Offer",
              "url": "https://wholemelts.online/",
              "priceCurrency": "USD",
              "price": "38.00",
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
            "name": "Whole Melt V6 / V7 2G Live Diamond Disposable",
            "url": "https://wholemelts.online/editions",
            "description": "Newest generation Whole Melt 2G disposable loaded with 88%-95% potency live diamond sauce, anti-clog ceramic core, and USB-C charging.",
            "brand": {
              "@type": "Brand",
              "name": "Whole Melt Extracts"
            },
            "offers": {
              "@type": "Offer",
              "url": "https://wholemelts.online/",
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
            "name": "Whole Melt Winter Edition Wax Jar Ounce (28G)",
            "url": "https://wholemelts.online/editions",
            "description": "Full 28-gram ounce jar of Whole Melt Winter Edition live resin badder and sugar wax for dab rigs and e-rigs.",
            "brand": {
              "@type": "Brand",
              "name": "Whole Melt Extracts"
            },
            "offers": {
              "@type": "Offer",
              "url": "https://wholemelts.online/",
              "priceCurrency": "USD",
              "price": "240.00",
              "availability": "https://schema.org/InStock",
              "itemCondition": "https://schema.org/NewCondition"
            }
          }
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://wholemelts.online/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How does the Whole Melt Dual Chamber disposable work?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The Whole Melt Dual Chamber houses two isolated 1-gram oil tanks (2G total) in one USB-C device. Use the selector switch or button clicks to vape Chamber A, Chamber B, or fire both chambers together to blend flavors."
          }
        },
        {
          "@type": "Question",
          "name": "Are Whole Melt Extracts real or fake?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Authentic Whole Melt Extracts feature embossed holographic packaging, flush USB-C ports (never Micro-USB), first-time scannable QR verification codes, and thick golden live diamond oil. Avoid fake street clones like unauthorized Chrome Hearts collabs."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between Whole Melt V6, V7, and Phase 5?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Phase 3 through Phase 6 represent sequential strain and packaging waves, while V5, V6, and V7 denote upgraded 2G hardware revisions featuring improved ceramic heating coils, wider oil windows, and stronger anti-clog airflow."
          }
        }
      ]
    }
  ]
}';
