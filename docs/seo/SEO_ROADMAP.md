# Duna — 30 / 60 / 90 / 180-Day SEO Execution Roadmap & KPI Framework

> **Honest Scope:** Timelines below organize engineering, content, and authority work into practical operating phases. Search engine indexing timelines and ranking movements depend on external competition and Google/Bing evaluation—never treated as guaranteed deadlines.

---

## Execution Phases

| Horizon | Focus Area | Concrete Deliverables | Owner / Responsibility |
| --- | --- | --- | --- |
| **Days 1–15** | Technical Foundation & Launch Readiness | Audit complete (Done); Centralized SEO, schema, favicons, brand logos, WebP assets, dedicated pages, XML sitemap, `robots.txt` configured (Done). Verify production `.env`, launch on verified domain, verify Search Console & Bing Webmaster properties, submit `/sitemap.xml`, configure GA4 ID. | Engineering + Domain Owner |
| **Days 16–30** | Local Entity & Service Verification | Complete Google Business Profile (only if eligible storefront or Srinagar SAB) and Bing Places; finalize verified business phone/email/social handles in `config/company.php` / `.env`; request indexing for core `/services/*`, `/solutions/*`, and `/work/*` pages; confirm zero 404/crawl errors in GSC. | Business Owner + Engineering |
| **Days 31–60** | Authority, Case Study Proof & Initial Guides | Gather client approvals to publish verified client testimonials/outcomes cleanly; publish 2–3 new customer guides addressing local queries (booking software, billing/ERP, tourism websites); establish LinkedIn Company Page, GitHub org, Clutch & GoodFirms profiles linking back cleanly; begin polite post-handover review requests on completed projects. | Engineering + Business Dev |
| **Days 61–90** | Search Console Tuning & CRO Refinement | Review actual Search Console impressions, CTR, and average position queries; refine title tags/meta descriptions on high-impression low-CTR pages; add missing FAQs surfacing inside GSC queries; review GA4 `generate_lead` conversion drop-offs on `/contact` and mobile layouts. | Engineering + Growth |
| **Days 91–180** | Vertical Expansion & Topical Depth | Ship new full case studies as additional Kashmir & Pan-India builds launch; add Healthcare / Real Estate / Distribution solution pages **only when backed by real completed builds**; improve regional internal linking and publish deep engineering benchmarks/architecture notes. | Full Team |

---

## KPI & Measurement Dashboard Framework

Track metrics cleanly separated across sources (never blend Google Ads or Maps pack results with organic web rankings):

1. **Google Search Console (`Organic Search`):** Total impressions, total clicks, non-branded commercial clicks (`"kashmir"`, `"srinagar"` queries without `"duna"`), average position by cluster, indexed vs excluded URLs, rich result / logo / favicon processing status, CrUX 75th-percentile Core Web Vitals (`LCP <= 2.5s`, `INP <= 200ms`, `CLS <= 0.1`).
2. **GA4 Conversion Outcomes (`Outcomes`):** Project form completion count (`generate_lead`), WhatsApp/phone/email link clicks (`contact_click`), service exploration triggers (`service_interest`), organic search landing-page conversion rate.
3. **Google Business Profile (`Local Search`, when verified):** Profile views (Search vs Maps), website click-throughs, phone calls, direction requests (if public location), review count & response timeliness.
4. **Google Images & AI Referrals:** Image search clicks in GSC Search Type filters (`Image`) and referral sessions from AI assistants (`chatgpt.com`, `perplexity.ai`, `copilot.microsoft.com`, `gemini.google.com`).
