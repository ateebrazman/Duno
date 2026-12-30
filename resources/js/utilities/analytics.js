export function trackEvent(name, params = {}) {
  if (typeof window.gtag !== 'function') return;
  try {
    window.gtag('event', name, params);
  } catch {
    // Ignore analytics execution errors
  }
}

export function trackPageView(path, title) {
  if (typeof window.gtag !== 'function') return;
  try {
    window.gtag('event', 'page_view', {
      page_location: window.location.href,
      page_path: path,
      page_title: title,
    });
  } catch {
    // Ignore analytics execution errors
  }
}

export function bindAnalyticsClicks() {
  document.addEventListener('click', (event) => {
    const contactLink = event.target.closest('[data-track-contact]');
    if (contactLink) {
      trackEvent('contact_click', { method: contactLink.dataset.trackContact || 'link' });
    }

    const serviceEl = event.target.closest('[data-track-service]');
    if (serviceEl) {
      trackEvent('service_interest', { service_slug: serviceEl.dataset.trackService });
    }

    const ctaEl = event.target.closest('[data-track-cta]');
    if (ctaEl) {
      trackEvent('cta_click', { placement: ctaEl.dataset.trackCta });
    }
  });
}
