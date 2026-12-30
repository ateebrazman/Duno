import { gsap, revealLines } from '../core/motion';

export function initFaqAccordions(root, cleanups) {
  const faq = root.querySelector('.faq');
  if (!faq) return;

  const title = faq.querySelector('.faq__title');
  if (title) {
    revealLines(title);
  }

  const list = faq.querySelector('.faq__list');
  const items = [...faq.querySelectorAll('.faq__item')];

  if (list && items.length > 0 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const tween = gsap.from(items, {
      y: 30,
      opacity: 0,
      stagger: 0.07,
      duration: 0.8,
      scrollTrigger: { trigger: list, start: 'top 85%', once: true },
    });
    cleanups.push(() => tween.kill());
  }

  const handlers = items.map((item, idx) => {
    const btn = item.querySelector('button');
    const onClick = () => {
      const wasOpen = item.classList.contains('is-open');
      items.forEach((other, oIdx) => {
        const open = !wasOpen && oIdx === idx;
        other.classList.toggle('is-open', open);
        other.querySelector('button')?.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    };
    btn?.addEventListener('click', onClick);
    return [btn, onClick];
  });

  cleanups.push(() => handlers.forEach(([btn, fn]) => btn?.removeEventListener('click', fn)));
}
