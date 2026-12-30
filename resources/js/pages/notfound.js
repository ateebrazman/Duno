import { EASE, addResponsiveMotion, gsap, splitText } from '../core/motion';
import { waitForGate } from '../core/loader';

export function initNotFoundPage(root, cleanups) {
  const lost = root.querySelector('.lost');
  if (!lost) return;

  addResponsiveMotion(lost, cleanups, ({ reduce }, container) => {
    if (reduce) return;

    const numSplit = splitText(container.querySelector('.lost__num'), 'chars');
    const tl = gsap
      .timeline({ paused: true })
      .from(numSplit.chars, {
        yPercent: 120,
        rotate: 12,
        stagger: 0.08,
        duration: 1.3,
        ease: EASE.out,
      })
      .from('.lost p, .lost .btn', { y: 20, opacity: 0, stagger: 0.1, duration: 0.8 }, 0.4);

    waitForGate().then(() => tl.play());

    gsap.to('.lost__spark', {
      rotation: 360,
      duration: 14,
      ease: 'none',
      repeat: -1,
    });
  });
}
