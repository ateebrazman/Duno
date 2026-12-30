import { EASE, ScrollTrigger, gsap, prefersReducedMotion, resetScroll, setScrollLocked } from './motion';
import { createGate } from './loader';
import { trackPageView } from '../utilities/analytics';

const PAGE_LABELS = {
  home: 'Home',
  about: 'Studio',
  services: 'Services',
  service: 'Service',
  solutions: 'Solutions',
  solution: 'Solution',
  team: 'Engineer',
  work: 'Work',
  project: 'Case study',
  journal: 'Insights',
  post: 'Insights',
  legal: 'Legal',
  contact: 'Contact',
  notfound: 'Lost',
};

let isTransitioning = false;

function isInternalHref(anchor) {
  let url;
  try {
    url = new URL(anchor.href, window.location.href);
  } catch {
    return null;
  }

  if (url.origin !== window.location.origin) return null;
  if (/\.[a-z0-9]+$/i.test(url.pathname)) return null;
  if (url.pathname === '/login' || url.pathname === '/logout' || url.pathname.startsWith('/admin')) return null;

  return url.pathname + url.search;
}

function currentRelativeUrl() {
  return window.location.pathname + window.location.search;
}

export function initRouter({ onBeforeSwap, onAfterSwap }) {
  async function navigate(targetUrl, { push = true } = {}) {
    if (isTransitioning || targetUrl === currentRelativeUrl()) return;

    const curtain = document.querySelector('.curtain');
    if (!curtain || prefersReducedMotion()) {
      window.location.href = targetUrl;
      return;
    }

    isTransitioning = true;
    setScrollLocked(true);

    const labelEl = curtain.querySelector('.curtain__label');
    const fetchPromise = fetch(targetUrl, {
      headers: { 'X-Duno-Navigate': '1' },
    }).then(async (res) => {
      const html = await res.text();
      return { ok: res.ok, status: res.status, html };
    });

    const guessPage = (() => {
      const cleanPath = targetUrl.split('?')[0].replace(/^\/+|\/+$/g, '');
      if (!cleanPath) return 'home';
      const [first, second] = cleanPath.split('/');
      if (first === 'work' && second) return 'project';
      if (first === 'journal' && second) return 'post';
      if (first === 'services' && second) return 'service';
      if (first === 'solutions' && second) return 'solution';
      if (first === 'team' && second) return 'team';
      if (first === 'privacy-policy' || first === 'terms') return 'legal';
      return PAGE_LABELS[first] ? first : 'notfound';
    })();

    labelEl.textContent = PAGE_LABELS[guessPage] ?? 'Duno';

    const openGate = createGate();

    const tlIn = gsap.timeline();
    tlIn
      .set(curtain, { visibility: 'visible', yPercent: 100 })
      .to(curtain, { yPercent: 0, duration: 0.75, ease: EASE.inOut })
      .fromTo(
        labelEl,
        { yPercent: 120 },
        { yPercent: 0, duration: 0.6, ease: EASE.out },
        0.35
      )
      .to('.page', { y: -90, opacity: 0.4, duration: 0.75, ease: EASE.inOut }, 0);

    let payload;
    try {
      const [, fetched] = await Promise.all([tlIn, fetchPromise]);
      payload = fetched;
    } catch {
      window.location.href = targetUrl;
      return;
    }

    const doc = new DOMParser().parseFromString(payload.html, 'text/html');
    const incomingMain = doc.querySelector('main#main');
    const currentMain = document.querySelector('main#main');

    if (!incomingMain || !currentMain) {
      window.location.href = targetUrl;
      return;
    }

    const nextPageKey = incomingMain.dataset.page || 'home';
    labelEl.textContent = PAGE_LABELS[nextPageKey] ?? labelEl.textContent;

    onBeforeSwap?.();

    document.title = doc.title;
    const syncMeta = (sel, attr) => {
      const nextVal = doc.querySelector(sel)?.getAttribute(attr);
      const curEl = document.querySelector(sel);
      if (nextVal && curEl) curEl.setAttribute(attr, nextVal);
    };
    syncMeta('meta[name="csrf-token"]', 'content');
    syncMeta('meta[name="description"]', 'content');
    syncMeta('link[rel="canonical"]', 'href');
    syncMeta('meta[property="og:title"]', 'content');
    syncMeta('meta[property="og:description"]', 'content');
    syncMeta('meta[property="og:url"]', 'content');
    syncMeta('meta[property="og:image"]', 'content');

    const nextLd = doc.querySelector('script[type="application/ld+json"]');
    const curLd = document.querySelector('script[type="application/ld+json"]');
    if (nextLd && curLd) {
      curLd.textContent = nextLd.textContent;
    }

    trackPageView(targetUrl, doc.title);

    currentMain.replaceWith(incomingMain);

    // Sync footer CTA presence cleanly (hidden on contact, visible elsewhere)
    const currentFooter = document.querySelector('footer.ftr');
    const incomingCta = doc.querySelector('footer.ftr .cta');
    const currentCta = currentFooter?.querySelector('.cta');
    if (currentFooter) {
      if (incomingCta && !currentCta) {
        currentFooter.prepend(incomingCta);
      } else if (!incomingCta && currentCta) {
        currentCta.remove();
      }
    }

    if (push) {
      window.history.pushState({ url: targetUrl }, '', targetUrl);
    }

    resetScroll();
    onAfterSwap?.(incomingMain, nextPageKey);
    ScrollTrigger.refresh();
    setScrollLocked(false);

    const tlOut = gsap.timeline();
    await tlOut
      .to(labelEl, { yPercent: -120, duration: 0.45, ease: 'power3.in' })
      .to(curtain, { yPercent: -100, duration: 0.85, ease: EASE.inOut }, 0.15)
      .add(openGate, 0.45)
      .set(curtain, { visibility: 'hidden' });

    incomingMain.focus({ preventScroll: true });
    isTransitioning = false;
  }

  document.addEventListener('click', (event) => {
    if (
      event.defaultPrevented ||
      event.button !== 0 ||
      event.metaKey ||
      event.ctrlKey ||
      event.shiftKey ||
      event.altKey
    ) {
      return;
    }

    const anchor = event.target?.closest?.('a[href]');
    if (!anchor || (anchor.target && anchor.target !== '_self') || anchor.hasAttribute('download')) {
      return;
    }

    const hrefAttr = anchor.getAttribute('href') || '';
    if (hrefAttr.startsWith('#') || hrefAttr.startsWith('mailto:') || hrefAttr.startsWith('tel:')) {
      return;
    }

    const targetUrl = isInternalHref(anchor);
    if (targetUrl !== null) {
      event.preventDefault();
      navigate(targetUrl, { push: true });
    }
  });

  window.addEventListener('popstate', () => {
    navigate(currentRelativeUrl(), { push: false });
  });

  return { navigate };
}
