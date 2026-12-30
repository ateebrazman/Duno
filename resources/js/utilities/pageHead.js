import { EASE, addResponsiveMotion, gsap, splitText } from '../core/motion';
import { waitForGate } from '../core/loader';

export function initPageHead(root, cleanups) {
  const head = root.querySelector('.phead');
  if (!head) return;

  addResponsiveMotion(head, cleanups, ({ reduce }, container) => {
    if (reduce) return;

    const title = container.querySelector('.phead__title');
    if (!title) return;

    const split = splitText(title, 'lines,chars');
    const tl = gsap
      .timeline({ paused: true })
      .from(split.chars, {
        yPercent: 115,
        rotate: 5,
        stagger: 0.018,
        duration: 1.15,
        ease: EASE.out,
      })
      .from(
        '.eyebrow, .phead__lead, .phead__aside > *, .phead__extra > *',
        { y: 26, opacity: 0, stagger: 0.07, duration: 0.9 },
        0.3
      );

    waitForGate().then(() => tl.play());
  });
}
