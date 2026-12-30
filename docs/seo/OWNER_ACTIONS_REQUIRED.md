# Owner Actions Required Before Production Indexing

The codebase, technical SEO architecture, structured data, favicons, brand images, WebP optimization, and documentation are implemented inside Laravel. Because third-party accounts and business decisions require owner authentication or policy approval, complete the following checklist before submitting Duna to search engines:

---

## 1. Environment & Domain Configuration (`.env`)

Update production `.env` variables once the live production domain and channels are active:

- `APP_URL=https://your-verified-domain.com`
- `SEO_CANONICAL_URL=https://your-verified-domain.com`
- `SEO_INDEXABLE=true` *(set `false` on any staging/preview domain so automatic `noindex, nofollow` + `Disallow: /` protects staging from duplicate indexing)*
- `SEO_ALLOW_AI_TRAINING=false` *(set `true` ONLY if you choose to allow `GPTBot`, `CCBot`, and `Google-Extended` model training access)*
- `DUNA_CONTACT_EMAIL=` *(official Duna business email)*
- `DUNA_CONTACT_PHONE=` *(official Duna contact phone number)*
- `DUNA_CONTACT_WHATSAPP=` *(official `https://wa.me/...` link if active)*
- `DUNA_ADDRESS_LINE_2=` *(official verified Srinagar street address, only if operating a public client office)*
- `DUNA_NOTIFICATION_EMAIL=` *(inbox where submitted contact enquiries should notify)*
- `DUNA_SOCIAL_GITHUB=`, `DUNA_SOCIAL_LINKEDIN=`, `DUNA_SOCIAL_INSTAGRAM=` *(official brand profiles)*

---

## 2. Search Console & Webmaster Tools Setup

1. **Google Search Console (`https://search.google.com/search-console/`):**
   - Add a **Domain Property** using DNS TXT verification (recommended) OR set `GOOGLE_SITE_VERIFICATION=...` in `.env` so `<meta name="google-site-verification">` renders automatically on all pages.
   - Submit sitemap URL: `https://your-verified-domain.com/sitemap.xml`.
   - Use **URL Inspection** on `/`, `/services/website-development`, `/services/software-development`, and `/work/stayos` to validate live rendering and request initial crawling.
   - Test structured data on live URLs via **Google Rich Results Test** (`https://search.google.com/test/rich-results`) and **Schema.org Validator** (`https://validator.schema.org/`).
2. **Bing Webmaster Tools (`https://www.bing.com/webmasters/`):**
   - Verify via GSC import or set `BING_SITE_VERIFICATION=...` in `.env`.
   - Submit `/sitemap.xml` so Bing and Microsoft Copilot discover Duna URLs promptly.

---

## 3. Google Analytics 4 (GA4) Setup

- Create a GA4 Web Stream inside Google Analytics for the live domain.
- Set `GA4_MEASUREMENT_ID=G-XXXXXXXXXX` in `.env` (already wired cleanly into `layouts/app.blade.php` and `resources/js/utilities/analytics.js`).
- Test live events using GA4 DebugView (`generate_lead`, `contact_click`, `service_interest`, `cta_click`).

---

## 4. Google Business Profile & Third-Party Verification

- Confirm GBP eligibility (`Software company` / `Website designer` in Srinagar or verified service area). Do **not** register fake co-working or virtual office addresses.
- Upload `/assets/brand/duna-icon.png` (`512×512`) as Logo and `/assets/brand/duna-social-cover.jpg` (`1200×630`) as Cover image.
- Confirm client permissions if you later wish to add direct client quotes, quantified traffic/revenue impact metrics, exact years of experience, or fixed starting price packages.
- Add genuine Duna attribution links ("Engineered by Duna" linking to canonical homepage where permitted by client agreement) on shipped client footers.
