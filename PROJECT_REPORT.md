# PROJECT_REPORT — Duna (High-Fidelity Laravel Recreation)

## 1. Executive Summary

This project recreates the **Fluxa** creative motion and brand studio website (`https://demo.codeandchill.store/fluxa/`) inside the existing **Laravel 13** application, rebranded cleanly to **Duna** across logos, wordmarks, navigation, metadata, favicons, studio contact details, copy, and route rendering while preserving the original visual system, page architecture, typography, motion choreography, and responsive behavior.

- **Reference URL:** `https://demo.codeandchill.store/fluxa/`
- **Local Implementation:** Laravel 13 (`PHP 8.5.9`), Blade views/components, Vite 8 (`@vite`), modular CSS custom properties, and ES module JavaScript powered by GSAP 3.15 (`ScrollTrigger`, `SplitText`, `Flip`) and Lenis `1.3.32`.
- **Original Downloaded Assets:** Preserved intact under `resources/views/fluxa/`, `resources/views/_cc/`, and `resources/views/favicon.svg`.

---

## 2. Reference Website Investigation & Reverse-Engineering

### 2.1 Underlying Reference Stack
Inspection of `resources/views/fluxa/index.html`, `resources/views/fluxa/assets/index-B8AJ-fif.css`, and `resources/views/fluxa/assets/index-B9iSIGER.js` (alongside live headless Chrome inspection) confirmed:
- **Framework:** React `19.3.0` SPA (`react-dom` client root), custom History API router (`Zu` / `cd` / `vd`) with GSAP cobalt curtain transitions.
- **Animation & Smooth Scroll:** GSAP (with `ScrollTrigger`, `SplitText`, and `Flip` `3.15.0`) + Lenis `1.3.23` (`lerp: 0.085`, `wheelMultiplier: 0.95`, `touchMultiplier: 1.4`).
- **Styling:** Hand-authored custom CSS (`index-B8AJ-fif.css`, 62,649 bytes minified) built around CSS custom properties, fluid `clamp()` typography, CSS Grid/Flexbox, `clip-path` wipes, sticky scroll runways (`--runway`), and animated film-grain overlay. No Three.js/WebGL scene is rendered on the live site (the 3D visuals are pre-rendered stills and scrubbed MP4 footage).

### 2.2 Design System Tokens
- **Palette:**
  - `--bone`: `#eeeae3` (primary light surface)
  - `--bone-2`: `#e5e0d6` (secondary warm stone surface)
  - `--paper`: `#f6f3ee` (form card surface)
  - `--ink`: `#0d0e12` (primary dark surface & light-mode ink)
  - `--ink-2`: `#16181f` / `--ink-3`: `#22252e`
  - `--cream`: `#f3efe8` (dark-mode text)
  - `--cobalt`: `#2b4dff` / `--cobalt-deep`: `#1d38d6` / `--cobalt-soft`: `#2b4dff24`
  - `--muted`: `#625e57` / `--muted-d`: `#a19e97`
  - `--line`: `#0d0e1221` / `--line-d`: `#f3efe824`
- **Typography (self-hosted `.woff2`):**
  - `--f-display`: `"Bricolage Grotesque"` (variable 200–800)
  - `--f-body`: `"Hanken Grotesk"` (variable 100–900)
  - `--f-serif`: `"Instrument Serif"` (400 italic, accent `<em>` styling)
- **Layout & Geometry:** `--max: 1760px`, `--gutter: clamp(20px, 3.6vw, 72px)`, `--radius: 22px`, `--hdr: 88px`, breakpoints at `1100px`, `820px`, and `560px`.

### 2.3 Pages & Routes Mapped
1. `/` (`home`) — Preloader, 360svh scrubbed hero (`hero-scroll.mp4` + 24fps SMPTE timecode HUD + clip-path expansion), Who We Are intro (`reveal__shutter`, word scrub, counters `140+` / `27` / `9`, spinning spark), marquee, 250svh Services deal fan-out with 3D pointer tilt, horizontal `Selected work` train with prev/next step controls and progress bar, 320svh `How we work` pinned process with rotating knot (`process-knot.png`), Cobalt testimonial voice + client marquee, and 3-column Journal preview.
2. `/about` (`about`) — Page header, wide scaling arch reveal, manifesto word opacity scrub, 3 animated rules, dark team section with staggered grayscale-to-color portraits & desktop parallax, and awards table with cursor-following floating project preview.
3. `/services` (`services`) — Sticky craft switcher (`01`–`04`) with clip-path image transitions & `?s=` deep-scroll, 3-tier pricing/engagement cards with 3D tilt, and accessible FAQ accordion.
4. `/work` (`work`) — Category filter pills (`All work`, `Brand`, `Digital`, `Motion`, `CGI`) with GSAP `Flip` layout transitions, `?cat=` query persistence, and 2-column staggered asymmetric grid (`wgrid__col--b` parallax).
5. `/work/{slug}` (`project`) — Full-bleed dark hero with parallax, facts strip, challenge/approach split, clip-path full-bleed interlude, zoomed detail + quote pair, animated results counters, and scaling next-project footer banner (`nocturne`, `orrin`, `oro`, `stridelab`, `mira`, `lumen`).
6. `/journal` (`journal`) — Topic filter pills (`All`, `Branding`, `Digital`, `Studio`, `CGI`, `Motion`), `?tag=` persistence, featured wide post + 3-column grid, and dark `"The monthly cut"` newsletter form backed by `POST /newsletter`.
7. `/journal/{slug}` (`post`) — Fixed cobalt scroll-progress bar, article hero reveal, copy-link clipboard + email sharing, and `"Keep reading"` cards.
8. `/contact` (`contact`) — Live Lisbon `HH:MM:SS` clock, dark hallway parallax photo, sticky enquiry card with multi-select craft chips, radio budget chips, `?plan=` pre-fill, client + Laravel FormRequest validation, and AJAX submission to `POST /contact`.
9. `404` (`errors/404.blade.php`) — Rotating spark + animated `404` character reveal + `"Back to the start"` button.

---

## 3. Resource Inventory

### 3.1 Preserved Downloaded Sources (`resources/views/`)
- `resources/views/fluxa/index.html`
- `resources/views/fluxa/assets/index-B8AJ-fif.css`
- `resources/views/fluxa/assets/index-B9iSIGER.js`
- `resources/views/fluxa/fonts/*` (3 WOFF2 font families)
- `resources/views/fluxa/photos/401-fluxa/*` (17 photos/renders)
- `resources/views/fluxa/textures/grain.png`
- `resources/views/fluxa/video/401-fluxa/hero-scroll.mp4`, `reel-loop.jpg`
- `resources/views/_cc/rec.e32d26ddc3.js`, `resources/views/favicon.svg`

### 3.2 Deployed Public Runtime Assets (`public/`)
All local runtime media lives in `public/assets/` with zero hotlinks to the Fluxa demo server:
- **Copied from `resources/views/fluxa/`:** 3 `.woff2` fonts, `grain.png`, `hero-scroll.mp4`, `reel-loop.jpg`, and 17 images under `public/assets/images/`.
- **Fetched from Live Reference (missing from local download):**
  - `public/assets/images/team-noor.jpg` (117,682 bytes)
  - `public/assets/images/team-elio.jpg` (149,728 bytes)
  - `public/assets/images/team-ada.jpg` (127,450 bytes)
  - `public/assets/images/team-kenji.jpg` (113,994 bytes)
  - `public/assets/videos/reel-loop.mp4` (992,529 bytes)
  - `public/assets/videos/hero-scroll.jpg` (60,843 bytes)
- **Generated Duna Brand Icons:**
  - `public/favicon.svg` (rebranded geometric `D` mark with `#2b4dff` motion trails on `#0d0e12`)
  - `public/favicon.ico` (840 bytes)
  - `public/apple-touch-icon.png` (2,801 bytes)

---

## 4. Architecture & Technology Decisions

1. **Server-First Laravel Blade + Progressive GSAP SPA Router:**
   - Replaced the client-only React bundle with native Laravel routing (`routes/web.php`), `PageController`, `EnquiryController`, FormRequest validation (`ContactEnquiryRequest`, `NewsletterSubscribeRequest`), and a centralized `App\Services\StudioData` repository shared cleanly with views via `AppServiceProvider`.
   - Every route returns complete, SEO-ready server-rendered HTML with Laravel named routes (`route()`), `@vite(...)`, and `<noscript>` support, while `resources/js/core/router.js` intercepts internal link clicks to execute the exact cobalt `.curtain` page transition, DOM swap (`<main id="main">`), active nav bar glide, ScrollTrigger cleanup/rebind, and Lenis reset without duplicating the framework stack with React.
2. **Duna Rebranding Execution:**
   - Created a new `<x-logo />` SVG monogram representing the letter **D** with matching `#2b4dff` motion trails at the identical `34x34` scale (`stroke-width: 4.2px`).
   - Replaced `Fluxa`, `hello@fluxa.studio`, `Fluxa Studio`, and page `<title>` / Open Graph metadata with **Duna**, `hello@duna.studio`, and **Duna Studio** across all views, emails, tests, and config (`config/app.php`, `.env`).
   - Kept giant loader (`loader__word`) and footer (`ftr__giant`) character reveal animations identical using `SplitText` (`chars`).

---

## 5. Created & Modified Files

### Backend & Configuration
- `app/Services/StudioData.php` — Structured studio metadata, nav, categories, 6 case studies, 4 services, process steps, stats, team, values, awards, clients, pricing plans, FAQs, 6 journal posts, and enquiry options.
- `app/Http/Controllers/PageController.php` — Renders all 8 page/detail routes and 404 aborts on unknown slugs.
- `app/Http/Controllers/EnquiryController.php` — Handles `POST /contact` and `POST /newsletter` JSON/redirect responses.
- `app/Http/Requests/ContactEnquiryRequest.php` & `app/Http/Requests/NewsletterSubscribeRequest.php` — Validation rules and messages matching the UI contracts.
- `app/Providers/AppServiceProvider.php` — Binds `StudioData` singleton and shares header/footer/menu data.
- `routes/web.php` — Registered all 10 named GET/POST routes.
- `config/app.php`, `.env`, `vite.config.js`, `package.json`, `composer.json` (`laravel/boost` dev package installed per `AGENTS.md`).

### Blade Views & Components
- `resources/views/layouts/app.blade.php`
- `resources/views/components/`: `button.blade.php`, `curtain.blade.php`, `cursor.blade.php`, `eyebrow.blade.php`, `footer.blade.php`, `header.blade.php`, `icon.blade.php`, `loader.blade.php`, `logo.blade.php`, `marquee.blade.php`, `menu-drawer.blade.php`, `page-head.blade.php`, `post-card.blade.php`, `project-card.blade.php`, `reel-modal.blade.php`, `reveal-image.blade.php`
- `resources/views/sections/home/`: `hero.blade.php`, `intro.blade.php`, `services-deal.blade.php`, `selected-work.blade.php`, `process.blade.php`, `voice.blade.php`, `latest-journal.blade.php`
- `resources/views/pages/`: `home.blade.php`, `about.blade.php`, `services.blade.php`, `work.blade.php`, `project.blade.php`, `journal.blade.php`, `post.blade.php`, `contact.blade.php`
- `resources/views/errors/404.blade.php`

### Styles & Modular JavaScript
- `resources/css/`: `app.css`, `tokens.css`, `base.css`, `components.css`, `sections.css`, `pages.css`, `responsive.css`
- `resources/js/`: `app.js`, `core/motion.js`, `core/loader.js`, `core/router.js`, `components/header.js`, `components/menu.js`, `components/reel.js`, `components/cursor.js`, `components/marquee.js`, `components/reveal.js`, `components/footer.js`, `utilities/pageHead.js`, `pages/home.js`, `pages/about.js`, `pages/services.js`, `pages/work.js`, `pages/project.js`, `pages/journal.js`, `pages/post.js`, `pages/contact.js`, `pages/notfound.js`

### Tests & Report
- `tests/Feature/DunaRoutesTest.php`
- `PROJECT_REPORT.md`

---

## 6. Installed Dependency Summary

- **NPM Runtime Dependencies:** `gsap@^3.15.1` (installed `3.15.1`), `lenis@^1.3.32` (installed `1.3.32`)
- **Composer Dev Dependencies:** `laravel/boost@^2.11` (installed `v2.11.2`)

---

## 7. Verification, Visual Regression & Test Results

### 7.1 Build, Code Style & PHPUnit Tests
- `vendor/bin/pint --dirty --format agent` — **Passed**
- `npm run build` — **Passed** (`public/build/assets/app-K-higCGC.css` 50.93 kB, `public/build/assets/app-CAe3O8mK.js` 212.91 kB, built in 542ms)
- `php artisan route:list --except-vendor` — Verified **10** named routes
- `php artisan view:cache` — **Passed**
- `php artisan test --compact` — **Passed** (`8` tests, `86` assertions across `ExampleTest` and `DunaRoutesTest`, including zero-`Fluxa` assertions across all routes and case studies, 404 handling, query filters, and form validation)

### 7.2 Automated Visual Comparison (`https://demo.codeandchill.store/fluxa/` vs `http://127.0.0.1:8000/`)
Measured via Playwright headless Chrome (`1440x900` desktop & `390x844` mobile) with `pixelmatch` (`threshold: 0.15`, film grain & Code&Chill preview pill hidden during static frame diffing):
- **Document Heights (1440×900):** Exact match on every page (`/` `15200px` vs `15200px`, `/about` `5783px`, `/services` `6557px`, `/work` `4750px`, `/work/nocturne` `5802px`, `/journal` `4075px`, `/journal/motion-first-identity` `4041px`, `/contact` `1992px`).
- **Computed Styles & Font Status:** All 3 fonts (`Bricolage Grotesque`, `Hanken Grotesk`, `Instrument Serif`) reported `loaded`; `.hero__title` (`109.44px` / `98.496px` line-height / `-4.9248px` letter-spacing), `.hdr__in` (`62px`), `.btn--solid` (`rgb(43, 77, 255)`, `54px` height), and section dimensions match to `0.1px`.
- **Pixel Similarity (`pixelmatch`):**
  - `01-home-hero`: `99.79%` (diffs confined to `Fluxa`→`Duna` branding and cue animation phase)
  - `02-hero-scrub`: `100.00%` (47 pixels diff)
  - `03-intro`: `97.71%` (entire intro identical; diff from scrolling `.marquee` ticker position)
  - `04-deal`: `99.99%`
  - `05-train-loaded` (all visible images decoded): `100.00%` (12 pixels diff)
  - `06-process-loaded` (knot decoded): `93.17%` (diff solely from the continuous `yPercent: -6` floating knot loop phase)
  - `07-voice`: `98.63%` (diffs from `Fluxa`→`Duna` copy wrapping + cobalt marquee scroll offset)
  - `08-latest`: `99.98%`
  - `09-footer`: `96.49%` (diffs confined to `Fluxa`→`Duna` logo/wordmark/email/copyright and live Lisbon clock)
  - `10-about`: `99.64%` (`20-about-team`: `99.86%`)
  - `11-services`: `99.94%`
  - `12-work`: `99.94%`
  - `13-project`: `99.89%`
  - `14-journal`: `99.94%`
  - `15-post`: `99.94%`
  - `16-contact`: `99.89%`
  - `17-404`: `99.94%`
  - `18-mobile-home` (`390x844`): `99.43%`
  - `19-mobile-menu` (`390x844`): `99.71%`

### 7.3 Responsive Sweep & Functional Verification
- **Viewport Widths Tested (`320`, `375`, `390`, `480`, `768`, `1024`, `1280`, `1440`, `1920`, `2560`):** `hasHorizontalOverflow: false` at all 10 widths; desktop nav switches to circular menu trigger below `1100px`.
- **Interactive Tests Verified in Browser:**
  - Curtain transitions between Home, Studio, Services, Work, Journal, and Contact (`2300ms` transitions, URL updates via `history.pushState`, zero console errors, zero failed network requests).
  - `/work` GSAP `Flip` filtering (`Brand` filter reduces cards to `2`).
  - `/services` FAQ accordion toggling (`aria-expanded` & `.is-open`).
  - `/journal` tag filtering (`Motion` filter -> `2` posts) and AJAX newsletter submission (`"You are on the list..."`).
  - `/contact` client-side validation (`4` inline field errors on empty submit) and AJAX brief submission (`"Thanks, Mariana."`).
  - Showreel `<dialog class="reel">` open/close and hero scroll-scrubbed `hero-scroll.mp4` timecode HUD (`00:00:05:21`).

---

## 8. Remaining Limitations & Differences

1. **Intentional Branding Deltas:** `Fluxa` → `Duna`, `hello@fluxa.studio` → `hello@duna.studio`, and a custom geometric **D** SVG monogram (`<x-logo />`) + favicons replacing the original **F** monogram. Because `Duna` has 4 characters versus `Fluxa`'s 5, the hero subtitle, About lead, footer giant wordmark, and testimonial first line wrap slightly differently where expected.
2. **Enquiry & Newsletter Persistence:** Matching the original client-side demo behavior, `POST /contact` and `POST /newsletter` validate inputs server-side via Laravel FormRequests and return clean JSON acknowledgements without creating database tables, mailers, or admin screens.
3. **Code&Chill Wrapper Removed:** Third-party marketplace tracking (`_cc/rec.e32d26ddc3.js`), `noindex` robots tag, and `.cc-preview-pill` floating purchase button present on the demo URL were excluded from the Duna application.

---

## 9. Local Development & Deployment Instructions

```bash
# Install PHP and JS dependencies (if setting up fresh)
composer install
npm install

# Build production Vite assets
npm run build

# Start the local Laravel server
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser, or run `npm run dev` alongside `php artisan serve` during active frontend development.
