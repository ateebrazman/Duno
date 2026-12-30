# Duna Website — Technical & On-Page SEO Audit

**Audit Date:** 2026-12-29  
**Audited Environment:** Local Laravel 13 Application (`http://127.0.0.1:8000`) via Headless Chrome & PHPUnit  
**Note on Domain:** No custom production domain was active in local `.env` (`APP_URL=http://localhost:8000`); production `SEO_CANONICAL_URL` is configured dynamically via environment settings without hardcoding localhost URLs.

---

## 1. Verified Baseline Audit Findings (Before SEO Engineering Pass)

| Check Area | Baseline Observation (Verified) | Severity | Resolution Applied |
| --- | --- | --- | --- |
| **Image `alt` Coverage** | Missing/empty `alt` counts detected: `/` (`10/22`), `/about` (`12/15`), `/services` (`14/14`), `/work` (`6/12`), `/work/stayos` (`8/10`), `/journal` (`9/9`) | **High** | Added contextual semantic `alt` descriptions on content, portfolio, article, and service visuals (preserving `alt=""` strictly inside `aria-hidden` chrome containers). |
| **Core Web Vitals / LCP (`/work`, `/journal`)** | Baseline Chrome audit recorded `LCP: 2676ms` on `/work` and `2672ms` on `/journal` (`TTFB 49ms`) due to `loading="lazy"` on first above-the-fold cards + JPEG payloads (`190–316 KB`) | **High** | Switched above-the-fold LCP cards/banners to `loading="eager" fetchpriority="high"` and converted portfolio/service/team/hero images to compressed WebP (`~48–197 KB`, up to 80% size reduction). |
| **Organization Logo Compliance** | Only SVG favicon and raster background `hero-still.jpg` existed; lacked a crawlable square `512×512` PNG logo visible on pure white backgrounds (`>=112×112` required by Google Organization schema) | **High** | Created `/assets/brand/duna-icon.png` (`512×512`), `duna-logo.svg`, `duna-logo.png`, `duna-logo-dark.png`, `duna-logo-light.png`, and `1200×630` `duna-social-cover.jpg`. |
| **Favicon Sizes & Manifest** | Missing explicit `32×32`, `48×48`, `96×96`, `192×192`, `512×512` PNG declarations and `site.webmanifest` | **Medium** | Generated crisp multi-resolution PNG favicons, valid multi-frame `favicon.ico` (`32×32 + 48×48`), `apple-touch-icon.png` (`180×180`), and `public/site.webmanifest`. |
| **Schema.org Entity Graph** | Emitted a single unlinked `ProfessionalService` script without `WebSite`, `WebPage`, `BreadcrumbList`, `Service`, `SoftwareApplication`, `BlogPosting`, or `Person` linkage | **High** | Engineered `App\Services\SeoService` emitting unified `@graph` with canonical `/#organization` and `/#website` IDs. |
| **Non-Branded URL Architecture** | Only top-level routes (`/`, `/services`, `/work`, `/journal`) existed; dedicated commercial intent clusters (custom websites, CRM/software, e-commerce, industry solutions, engineer profiles, legal) lacked dedicated landing routes | **High** | Added focused `/services/{slug}`, `/solutions` + `/solutions/{slug}`, `/team/{slug}`, `/privacy-policy`, `/terms`, plus `/blog` → `/journal` `301` redirects. |
| **Homepage Keyword & Visible Text Clarity** | Hero `<h1>` (`"Building digital tomorrow."`) lacked explicit non-branded core terms (`Websites`, `Software`, `Kashmir`), and FAQ/industry coverage was absent from homepage HTML | **Medium** | Updated visible Hero `<h1>` to `"Websites & Software in Kashmir."` keeping exact 3-line glyph constraints, plus added visible AEO Q&A & industry links in `.faq` on home. |
| **Crawler Policy & Image Sitemap** | Static `public/robots.txt` used relative `Sitemap: /sitemap.xml` and lacked explicit separation of search/AI-search vs AI training bots; sitemap lacked `<image:image>` entries | **Medium** | Replaced static `robots.txt` with `RobotsController` (environment-aware `noindex`, `OAI-SearchBot`/`Googlebot`/`Bingbot` allowance, `GPTBot` opt-out default, absolute sitemap URL) and upgraded `SitemapController` with Google Image Sitemap tags. |
| **URL Normalization** | Uppercase paths (`/Work/StayOS`) and `/index.php` requests lacked unified `301` normalization; `404` lacked explicit `noindex, nofollow` | **Low** | Added `NormalizeSeoUrl` middleware + `noindex, nofollow` meta and headers on `404` & staging environments. |

---

## 2. Baseline Measurements Summary (Pre-Optimization Chrome Audit)

- **Indexability:** All primary routes returned HTTP `200`; `/nonexistent-route` correctly returned `404`.
- **Rendering:** Laravel server-side Blade rendering exposed full headings, descriptions, and structured sections directly in initial HTML (`view-source`), without waiting for GSAP or JS execution.
- **Performance (`127.0.0.1` Lab Timing):**
  - `/` — `TTFB: 144ms`, `FCP: 340ms`, `LCP: 388ms`, `CLS: 0.001`
  - `/about` — `TTFB: 65ms`, `FCP: 244ms`, `LCP: 244ms`, `CLS: 0.001`
  - `/services` — `TTFB: 55ms`, `FCP: 204ms`, `LCP: 240ms`, `CLS: 0.001`
  - `/work` — `TTFB: 49ms`, `FCP: 188ms`, `LCP: 2676ms` *(fixed via eager loading above-the-fold cards + WebP)*
  - `/journal` — `TTFB: 49ms`, `FCP: 164ms`, `LCP: 2672ms` *(fixed via eager loading featured article cover + WebP)*

*Note: Local measurements reflect local machine lab speed cleanly separated from live Search Console Core Web Vitals field data (CrUX 75th percentile), which must be monitored after production deployment.*
