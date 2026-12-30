import { EASE, gsap, prefersReducedMotion, scrollToTarget, splitText, staggerFromTo } from '../core/motion';
import { initMagneticButtons } from './reveal';

let footerCtx = null;

export function refreshFooter() {
  const footer = document.querySelector('footer.ftr');
  if (!footer) return;

  initMagneticButtons(footer);

  footerCtx?.revert();
  if (prefersReducedMotion()) return;

  footerCtx = gsap.context(() => {
    const giantEl = footer.querySelector('.ftr__giant');
    if (giantEl) {
      const split = splitText(giantEl, 'chars');
      staggerFromTo(
        gsap.timeline({
          scrollTrigger: {
            trigger: giantEl,
            start: 'top bottom',
            end: 'bottom bottom',
            scrub: 0.6,
          },
        }),
        split.chars,
        { yPercent: 105 },
        { yPercent: 0, duration: 1, ease: 'none' },
        0.12
      );
    }

    const ctaEl = footer.querySelector('.cta');
    if (ctaEl) {
      gsap.from('.cta__panel', {
        scale: 0.9,
        yPercent: 8,
        ease: 'none',
        scrollTrigger: {
          trigger: '.cta',
          start: 'top bottom',
          end: 'top 30%',
          scrub: 0.6,
        },
      });

      const ctaTitle = footer.querySelector('.cta__title');
      if (ctaTitle) {
        const splitCta = splitText(ctaTitle, 'lines');
        gsap.from(splitCta.lines, {
          yPercent: 110,
          stagger: 0.1,
          duration: 1.1,
          ease: EASE.out,
          scrollTrigger: {
            trigger: ctaTitle,
            start: 'top 85%',
            once: true,
          },
        });
      }

      gsap.to('.cta__glow', {
        xPercent: 18,
        yPercent: -10,
        duration: 6,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
      });
    }
  }, footer);
}

export function initFooter() {
  const footer = document.querySelector('footer.ftr');
  if (!footer) return;

  const hmEl = footer.querySelector('[data-studio-hm], [data-lisbon-hm]');
  const updateClock = () => {
    if (!hmEl) return;
    const tz = hmEl.dataset.tz || 'Asia/Kolkata';
    hmEl.textContent = new Intl.DateTimeFormat('en-GB', {
      hour: '2-digit',
      minute: '2-digit',
      timeZone: tz,
    }).format(new Date());
  };

  updateClock();
  window.setInterval(updateClock, 15000);

  const topBtn = footer.querySelector('.ftr__top');
  topBtn?.addEventListener('click', () => scrollToTarget(0));

  refreshFooter();
}
