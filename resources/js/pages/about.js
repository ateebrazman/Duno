import { EASE, addResponsiveMotion, gsap, hasFinePointer, revealLines, splitText } from '../core/motion';
import { initPageHead } from '../utilities/pageHead';

export function initAboutPage(root, cleanups) {
  initPageHead(root, cleanups);

  const wide = root.querySelector('.wide');
  if (wide) {
    addResponsiveMotion(wide, cleanups, ({ reduce }) => {
      if (reduce) return;

      gsap.fromTo(
        '.wide__frame',
        { scale: 0.78 },
        {
          scale: 1,
          ease: 'none',
          scrollTrigger: { trigger: '.wide', start: 'top 90%', end: 'top 10%', scrub: 0.8 },
        }
      );

      gsap.fromTo(
        '.wide__frame img',
        { scale: 1.3 },
        {
          scale: 1.05,
          ease: 'none',
          scrollTrigger: { trigger: '.wide', start: 'top bottom', end: 'bottom top', scrub: true },
        }
      );
    });
  }

  const manifesto = root.querySelector('.manifesto');
  if (manifesto) {
    addResponsiveMotion(manifesto, cleanups, ({ reduce }, container) => {
      if (reduce) return;
      const split = splitText(container.querySelector('.manifesto__text'), 'words');
      gsap.fromTo(
        split.words,
        { opacity: 0.12 },
        {
          opacity: 1,
          stagger: 0.1,
          ease: 'none',
          scrollTrigger: { trigger: '.manifesto__text', start: 'top 78%', end: 'bottom 50%', scrub: true },
        }
      );
    });
  }

  const values = root.querySelector('.values');
  if (values) {
    addResponsiveMotion(values, cleanups, ({ reduce }, container) => {
      revealLines(container.querySelector('.values__title'));
      if (reduce) return;

      gsap.from('.value', {
        y: 60,
        opacity: 0,
        stagger: 0.12,
        duration: 1.1,
        scrollTrigger: { trigger: '.values__grid', start: 'top 85%', once: true },
      });

      gsap.from('.value__rule', {
        scaleX: 0,
        transformOrigin: 'left',
        stagger: 0.12,
        duration: 1.4,
        ease: EASE.inOut,
        scrollTrigger: { trigger: '.values__grid', start: 'top 85%', once: true },
      });
    });
  }

  const team = root.querySelector('.team');
  if (team) {
    addResponsiveMotion(team, cleanups, ({ reduce, desktop }, container) => {
      revealLines(container.querySelector('.team__title'));
      if (reduce) return;

      gsap.from('.member', {
        y: 90,
        opacity: 0,
        stagger: 0.12,
        duration: 1.2,
        scrollTrigger: { trigger: '.team__grid', start: 'top 85%', once: true },
      });

      if (desktop) {
        gsap.utils.toArray('.member', container).forEach((card, index) => {
          const target = card.querySelector('.member__wrap') ?? card;
          gsap.fromTo(
            target,
            { y: index % 2 ? -10 : 12 },
            {
              y: index % 2 ? -36 : 36,
              ease: 'none',
              scrollTrigger: { trigger: '.team__grid', start: 'top bottom', end: 'bottom top', scrub: true },
            }
          );
        });
      }
    });
  }

  const awards = root.querySelector('.awards');
  if (awards) {
    addResponsiveMotion(awards, cleanups, ({ reduce }, container) => {
      revealLines(container.querySelector('.awards__title'));

      if (!reduce) {
        gsap.from('.award', {
          y: 40,
          opacity: 0,
          stagger: 0.08,
          duration: 0.9,
          scrollTrigger: { trigger: '.awards__list', start: 'top 85%', once: true },
        });
      }

      const floatBox = container.querySelector('.awards__float');
      const list = container.querySelector('.awards__list');
      if (!floatBox || !list || reduce || !hasFinePointer()) return;

      const xTo = gsap.quickTo(floatBox, 'x', { duration: 0.6, ease: 'power3.out' });
      const yTo = gsap.quickTo(floatBox, 'y', { duration: 0.6, ease: 'power3.out' });

      const onMove = (event) => {
        xTo(event.clientX + 30);
        yTo(event.clientY - 110);
        const item = event.target.closest('.award');
        floatBox.querySelectorAll('[data-work]').forEach((imgWrap) => {
          imgWrap.classList.toggle('is-on', Boolean(item) && imgWrap.dataset.work === item.dataset.work);
        });
      };

      const onEnter = () => gsap.to(floatBox, { opacity: 1, scale: 1, duration: 0.4 });
      const onLeave = () => gsap.to(floatBox, { opacity: 0, scale: 0.8, duration: 0.4 });

      list.addEventListener('pointermove', onMove);
      list.addEventListener('pointerenter', onEnter);
      list.addEventListener('pointerleave', onLeave);

      return () => {
        list.removeEventListener('pointermove', onMove);
        list.removeEventListener('pointerenter', onEnter);
        list.removeEventListener('pointerleave', onLeave);
      };
    });
  }
}
