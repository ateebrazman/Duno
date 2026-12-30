# Duna — Answer Engine Optimization (AEO) & Generative Engine Optimization (GEO)

## 1. Objective

Improve Duna's visibility, factual accuracy, and citation eligibility across traditional search features and AI discovery platforms—**Google AI search experiences, Bing Copilot, ChatGPT Search, Gemini, and Perplexity**—without manipulative hidden instructions or fabricated data.

---

## 2. Crawler Accessibility Architecture (`RobotsController`)

Search discovery crawlers and model training crawlers operate independently and are controlled separately inside `config/seo.php` and [RobotsController.php](../../app/Http/Controllers/RobotsController.php):

- **Search Retrieval & Answer Bots Allowed (`Allow: /`):**
  - `Googlebot`, `Googlebot-Image`, `Bingbot`, `Applebot`
  - `OAI-SearchBot` (OpenAI's search index bot powering ChatGPT Search citations; allowed independently of training)
  - `PerplexityBot`
- **Model Training Crawlers Opted Out by Default (`Disallow: /`):**
  - `GPTBot`, `CCBot`, `Google-Extended` (controlled cleanly by `SEO_ALLOW_AI_TRAINING=false` in `.env` so the owner can reverse explicitly if desired).
- **Note on `llms.txt`:** Adding a `/llms.txt` file is intentionally omitted by default or noted as **optional only**—it is neither a Google ranking factor nor a guarantee of AI inclusion. Server-rendered semantic HTML, verified case studies, and clean Schema.org markup serve crawlers universally.

---

## 3. Entity Disambiguation & Knowledge Graph Signals

Because the name **"Duna"** overlaps globally with unrelated products or regions, entity clarity relies on connecting explicit domain descriptors everywhere:

- Canonical entity graph (`/#organization` + `/#website`) ties **Duna** consistently to **Custom Software Engineering & Web Development**, **Srinagar**, **Jammu and Kashmir**, and **India**.
- Author attribution ties articles directly to **Irfan Manzoor** (`/team/irfan-manzoor`) and **Ateeb Ramzan** (`/team/ateeb-ramzan`) with `Person` schemas referencing `worksFor: /#organization`.
- Real, verifiable projects (`StayOS`, `BeetFlow`, `Driyum`, `Al Barr Foods`, `Frontier Mashaal`, `PW Climate`) provide grounded software entities rather than generic claims.

---

## 4. AEO Content Mechanics Implemented

- **Direct Question Headings & Concise Answers:** Visible FAQ accordions on `/`, `/services`, `/services/{slug}`, and `/solutions/{slug}` directly address buyer queries (*"How is website development pricing determined in Kashmir?"*, *"Do you build hotel PMS or dry fruit stores?"*, *"Who maintains ownership of custom code?"*).
- **Customer Decision Guides in `/journal`:** Dedicated guides explaining Kashmir website cost scoping, custom Laravel builds vs WordPress trade-offs, and Kashmiri hospitality management software give clear facts and comparison context extractable cleanly by RAG/AI engines.
- **Zero Dark Patterns:** No cloaked crawler text, no prompt injections, and no fake statistics or fabricated third-party citations.

---

## 5. Verification Boundaries

AI systems synthesize responses dynamically using external web consensus, domain mentions, citations, and real user trust signals outside an organization's own domain. Technical compliance ensures crawlers can fetch and understand Duna cleanly; external citations (LinkedIn, GitHub, Clutch, GoodFirms, live client footer credits) are required over time to build off-site consensus.
