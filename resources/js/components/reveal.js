import { EASE, ScrollTrigger, addResponsiveMotion, gsap, initMagnetic } from '../core/motion';

export function initReveals(root, cleanups) {
  root.querySelectorAll('.reveal').forEach((el) => {
    addResponsiveMotion(el, cleanups, ({ reduce }, container) => {
      if (reduce) return;

      const shutter = container.querySelector('.reveal__shutter');
      const img = container.querySelector('img');
      const pill = container.querySelector('.reveal__pill');
      const drift = container.querySelector('.reveal__drift');

      const tl = gsap.timeline({
        scrollTrigger: { trigger: container, start: 'top 85%', once: true },
      });

      if (shutter) {
        tl.fromTo(shutter, { scaleY: 1 }, { scaleY: 0, duration: 1.3, ease: EASE.inOut });
      }
      if (img) {
        tl.from(img, { scale: 1.3, duration: 1.8, ease: EASE.out }, 0.1);
      }
      if (pill) {
        tl.from(pill, { y: 20, opacity: 0, duration: 0.8 }, 0.8);
      }

      if (drift) {
        gsap.fromTo(
          drift,
          { yPercent: -6 },
          {
            yPercent: 6,
            ease: 'none',
            scrollTrigger: {
              trigger: container,
              start: 'top bottom',
              end: 'bottom top',
              scrub: true,
            },
          }
        );
      }
    });
  });
}

export function initMagneticButtons(root, cleanups) {
  root.querySelectorAll('.btn').forEach((btn) => {
    if (btn.dataset.magBound) return;
    btn.dataset.magBound = '1';
    const cleanup = initMagnetic(btn, 0.24);
    if (cleanups) {
      cleanups.push(cleanup);
    }
  });
}

export function bindImages(root) {
  root.querySelectorAll('img').forEach((img) => {
    if (img.dataset.dunoImgBound) return;
    img.dataset.dunoImgBound = '1';

    img.addEventListener('load', () => ScrollTrigger.refresh());
    img.addEventListener('error', () => img.classList.add('is-missing'));
    if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) {
      img.classList.add('is-missing');
    }
  });
}
