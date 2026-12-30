import { EASE, addResponsiveMotion, animateCounter, gsap, revealLines, splitText } from '../core/motion';
import { waitForGate } from '../core/loader';

export function initProjectPage(root, cleanups) {
  const caseEl = root.querySelector('.case');
  if (!caseEl) return;

  addResponsiveMotion(caseEl, cleanups, ({ reduce }, container) => {
    container.querySelectorAll('[data-count]').forEach((el) => {
      animateCounter(el, Number(el.dataset.count));
    });

    revealLines(container.querySelector('.case__intro'));
    container.querySelectorAll('.case__col h2').forEach((h2) => revealLines(h2));

    if (reduce) return;

    const titleSplit = splitText(container.querySelector('.case__title'), 'chars');
    const heroTl = gsap
      .timeline({ paused: true })
      .fromTo('.case__hero-pic img', { scale: 1.35 }, { scale: 1.08, duration: 2.2, ease: EASE.out })
      .from(titleSplit.chars, { yPercent: 115, stagger: 0.03, duration: 1.2, ease: EASE.out }, 0.2)
      .from('.case__crumb, .case__kind', { y: 20, opacity: 0, stagger: 0.08, duration: 0.8 }, 0.5);

    waitForGate().then(() => heroTl.play());

    gsap.to('.case__hero-pic', {
      yPercent: 18,
      ease: 'none',
      scrollTrigger: { trigger: '.case__hero', start: 'top top', end: 'bottom top', scrub: true },
    });

    gsap.to('.case__hero-copy', {
      yPercent: -40,
      opacity: 0,
      ease: 'none',
      scrollTrigger: { trigger: '.case__hero', start: 'top top', end: 'bottom 30%', scrub: true },
    });

    gsap.from('.case__fact', {
      y: 30,
      opacity: 0,
      stagger: 0.08,
      duration: 0.9,
      scrollTrigger: { trigger: '.case__facts', start: 'top 88%', once: true },
    });

    gsap.fromTo(
      '.case__open',
      { clipPath: 'inset(12% 18% 12% 18% round 28px)' },
      {
        clipPath: 'inset(0% 0% 0% 0% round 0px)',
        ease: 'none',
        scrollTrigger: { trigger: '.case__open', start: 'top 85%', end: 'center 50%', scrub: 0.8 },
      }
    );

    gsap.fromTo(
      '.case__open img',
      { scale: 1.25 },
      {
        scale: 1,
        ease: 'none',
        scrollTrigger: { trigger: '.case__open', start: 'top bottom', end: 'bottom top', scrub: true },
      }
    );

    gsap.utils.toArray('.case__pair > *', container).forEach((el, idx) => {
      gsap.from(el, {
        y: 100 + idx * 60,
        opacity: 0,
        duration: 1.3,
        ease: EASE.out,
        scrollTrigger: { trigger: el, start: 'top 92%', once: true },
      });
    });

    gsap.from('.case__result', {
      y: 50,
      opacity: 0,
      stagger: 0.12,
      duration: 1,
      scrollTrigger: { trigger: '.case__results', start: 'top 85%', once: true },
    });

    gsap.fromTo(
      '.case__next-pic',
      { scale: 0.7 },
      {
        scale: 1,
        ease: 'none',
        scrollTrigger: { trigger: '.case__next', start: 'top bottom', end: 'top 20%', scrub: 0.8 },
      }
    );
  });
}
