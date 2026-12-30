import { EASE, addResponsiveMotion, gsap, splitText } from '../core/motion';
import { waitForGate } from '../core/loader';

export function initPostPage(root, cleanups) {
  const article = root.querySelector('.article');
  if (!article) return;

  addResponsiveMotion(article, cleanups, ({ reduce }, container) => {
    gsap.fromTo(
      '.article__progress',
      { scaleX: 0 },
      {
        scaleX: 1,
        ease: 'none',
        scrollTrigger: {
          trigger: '.article__body',
          start: 'top 60%',
          end: 'bottom 60%',
          scrub: true,
        },
      }
    );

    if (reduce) return;

    const titleSplit = splitText(container.querySelector('.article__title'), 'lines,words');
    const tl = gsap
      .timeline({ paused: true })
      .from(titleSplit.words, {
        yPercent: 115,
        stagger: 0.03,
        duration: 1.1,
        ease: EASE.out,
      })
      .from(
        '.article__meta > *, .article__back',
        { y: 20, opacity: 0, stagger: 0.06, duration: 0.8 },
        0.25
      );

    waitForGate().then(() => tl.play());

    gsap.utils.toArray('.article__body p', container).forEach((p) => {
      gsap.from(p, {
        y: 30,
        opacity: 0,
        duration: 1,
        scrollTrigger: { trigger: p, start: 'top 88%', once: true },
      });
    });
  });

  const copyBtn = article.querySelector('[data-copy-link]');
  if (copyBtn) {
    let resetTimer = null;
    const onCopy = async () => {
      try {
        await navigator.clipboard.writeText(window.location.href);
        copyBtn.innerHTML =
          '<svg class="ico" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Link copied';
        clearTimeout(resetTimer);
        resetTimer = window.setTimeout(() => {
          copyBtn.textContent = 'Copy link';
        }, 2000);
      } catch {
        // Ignore clipboard denial
      }
    };
    copyBtn.addEventListener('click', onCopy);
    cleanups.push(() => {
      copyBtn.removeEventListener('click', onCopy);
      clearTimeout(resetTimer);
    });
  }
}
