import {
  EASE,
  ScrollTrigger,
  addResponsiveMotion,
  animateCounter,
  gsap,
  initTilt,
  revealLines,
  scrollToTarget,
  splitText,
  staggerFromTo,
} from '../core/motion';
import { waitForGate } from '../core/loader';
import { initFaqAccordions } from '../components/faq';

const HERO_FOCAL = { x: 0.5, y: 0.5 };

export function initHomePage(root, cleanups) {
  // 1. Hero
  const hero = root.querySelector('.hero');
  if (hero) {
    const cueBtn = hero.querySelector('.hero__cue');
    const onCueClick = () => scrollToTarget(window.innerHeight * 1.2);
    cueBtn?.addEventListener('click', onCueClick);
    cleanups.push(() => cueBtn?.removeEventListener('click', onCueClick));

    addResponsiveMotion(hero, cleanups, ({ reduce, desktop }, container) => {
      const media = container.querySelector('.hero__media');
      const slot = container.querySelector('.hero__slot');
      const canvas = container.querySelector('.hero__canvas');
      const tc = container.querySelector('.hero__tc');
      const stage = container.querySelector('.hero__stage');

      const getSlotInset = () => {
        const slotRect = slot.getBoundingClientRect();
        const stageRect = stage.getBoundingClientRect();
        return `inset(${slotRect.top - stageRect.top}px ${stageRect.right - slotRect.right}px ${stageRect.bottom - slotRect.bottom}px ${slotRect.left - stageRect.left}px round 26px)`;
      };

      container.style.setProperty('--runway', reduce ? '100svh' : desktop ? '360svh' : '270svh');

      if (reduce) {
        gsap.set(media, { clipPath: getSlotInset() });
        return;
      }

      const titleSplit = splitText(container.querySelector('.hero__title'), 'chars');
      const entranceTl = gsap
        .timeline({ paused: true })
        .from(titleSplit.chars, {
          yPercent: 115,
          rotate: 6,
          stagger: 0.025,
          duration: 1.2,
          ease: EASE.out,
        })
        .from(
          '.hero__copy .eyebrow, .hero__sub, .hero__actions > *',
          { y: 30, opacity: 0, stagger: 0.08, duration: 1 },
          0.35
        )
        .from('.hero__inner', { scale: 1.35, duration: 1.8, ease: EASE.out }, 0)
        .from(media, { yPercent: 12, opacity: 0, duration: 1.4, ease: EASE.out }, 0.1)
        .from('.hero__cue, .hero__rail', { opacity: 0, duration: 0.8 }, 0.9);

      waitForGate().then(() => entranceTl.play());

      gsap.set('.hero__over .ol > span', { yPercent: 110 });

      const scrollTl = gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: {
          trigger: container,
          start: 'top top',
          end: 'bottom bottom',
          scrub: 0.9,
          invalidateOnRefresh: true,
          refreshPriority: 9,
        },
      });

      scrollTl
        .fromTo(
          media,
          { clipPath: getSlotInset },
          { clipPath: 'inset(0px 0px 0px 0px round 0px)', duration: 0.42, ease: 'power2.inOut' },
          0
        )
        .fromTo(
          '.hero__zoom',
          {
            x: () => {
              const slotRect = slot.getBoundingClientRect();
              const stageRect = stage.getBoundingClientRect();
              return slotRect.left + slotRect.width / 2 - (stageRect.left + stageRect.width * HERO_FOCAL.x);
            },
            y: () => {
              const slotRect = slot.getBoundingClientRect();
              const stageRect = stage.getBoundingClientRect();
              return slotRect.top + slotRect.height / 2 - (stageRect.top + stageRect.height * HERO_FOCAL.y);
            },
            scale: () => {
              const w = stage.offsetWidth;
              const h = stage.offsetHeight;
              const halfSlotW = slot.offsetWidth / 2;
              const halfSlotH = slot.offsetHeight / 2;
              const minScale = Math.max(
                halfSlotW / (w * HERO_FOCAL.x),
                halfSlotW / (w * (1 - HERO_FOCAL.x)),
                halfSlotH / (h * HERO_FOCAL.y),
                halfSlotH / (h * (1 - HERO_FOCAL.y))
              );
              return gsap.utils.clamp(0.45, 1, Math.max(minScale, slot.offsetHeight / (h * 0.9)));
            },
          },
          { x: 0, y: 0, scale: 1, duration: 0.42, ease: 'power2.inOut' },
          0
        )
        .to('.hero__line--1', { xPercent: -28, opacity: 0, duration: 0.3 }, 0)
        .to('.hero__line--2', { xPercent: 22, opacity: 0, duration: 0.3 }, 0.02)
        .to('.hero__line--3', { xPercent: -16, opacity: 0, duration: 0.3 }, 0.04)
        .to('.hero__copy .eyebrow, .hero__sub, .hero__actions, .hero__cue', { y: -60, opacity: 0, duration: 0.2 }, 0)
        .to('.hero__shade', { opacity: 1, duration: 0.3 }, 0.25)
        .from('.hero__hud', { opacity: 0, duration: 0.1 }, 0.4)
        .to(
          '.hero__over .ol > span',
          { yPercent: -110, stagger: 0.04, duration: 0.16, ease: 'power2.in' },
          0.8
        )
        .to('.hero__rail-fill', { scaleY: 1, duration: 1 }, 0)
        .to({}, { duration: 1 }, 0);

      staggerFromTo(
        scrollTl,
        gsap.utils.toArray('.hero__over .ol > span', container),
        { yPercent: 110 },
        { yPercent: 0, duration: 0.18, ease: 'power2.out' },
        0.05,
        0.42
      );

      let targetProgress = 0;
      let smoothProgress = 0;

      const motionTrigger = ScrollTrigger.create({
        trigger: container,
        start: 'top top',
        end: 'bottom bottom',
        onUpdate: (self) => {
          targetProgress = self.progress;
        },
      });

      const ctx = canvas ? canvas.getContext('2d') : null;
      let cw = 0;
      let ch = 0;
      const nodes = Array.from({ length: 18 }, (_, i) => ({
        angle: (i / 18) * Math.PI * 2,
        lat: ((i % 5) - 2) * 0.42,
        radius: 0.22 + (i % 3) * 0.06,
      }));

      const resizeCanvas = () => {
        if (!canvas) return;
        const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        cw = canvas.clientWidth || window.innerWidth;
        ch = canvas.clientHeight || window.innerHeight;
        canvas.width = Math.round(cw * dpr);
        canvas.height = Math.round(ch * dpr);
        if (ctx) ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      };
      resizeCanvas();
      window.addEventListener('resize', resizeCanvas);

      const renderTelemetry = (timeSec) => {
        smoothProgress += (targetProgress - smoothProgress) * 0.12;
        if (Math.abs(targetProgress - smoothProgress) < 0.001) smoothProgress = targetProgress;

        if (tc) {
          const fakeSec = smoothProgress * 8;
          const frames = Math.floor((fakeSec % 1) * 24);
          tc.textContent = `00:00:${String(Math.floor(fakeSec)).padStart(2, '0')}:${String(frames).padStart(2, '0')}`;
        }

        if (!ctx || !cw || !ch) return;
        ctx.clearRect(0, 0, cw, ch);

        const cx = cw * 0.5;
        const cy = ch * 0.5;
        const baseR = Math.min(cw, ch) * (0.28 + smoothProgress * 0.16);
        const rot = timeSec * 0.18 + smoothProgress * 2.4;

        ctx.save();
        ctx.strokeStyle = `rgba(43, 77, 255, ${0.14 + smoothProgress * 0.16})`;
        ctx.lineWidth = 1.25;
        for (let r = 0; r < 3; r++) {
          ctx.beginPath();
          ctx.ellipse(cx, cy, baseR * (0.72 + r * 0.22), baseR * (0.32 + r * 0.12), rot * (r % 2 ? 0.5 : -0.4), 0, Math.PI * 2);
          ctx.stroke();
        }

        const projected = nodes.map((n) => {
          const a = n.angle + rot;
          const x = cx + Math.cos(a) * Math.cos(n.lat) * baseR;
          const y = cy + Math.sin(n.lat) * baseR * 0.72 + Math.sin(a) * baseR * 0.22;
          return { x, y, depth: Math.sin(a) };
        });

        ctx.strokeStyle = `rgba(142, 160, 255, ${0.16 + smoothProgress * 0.18})`;
        ctx.lineWidth = 1;
        for (let i = 0; i < projected.length; i++) {
          const next = projected[(i + 1) % projected.length];
          ctx.beginPath();
          ctx.moveTo(projected[i].x, projected[i].y);
          ctx.lineTo(next.x, next.y);
          ctx.stroke();
        }

        projected.forEach((pt) => {
          const alpha = 0.35 + (pt.depth + 1) * 0.28;
          ctx.fillStyle = `rgba(142, 160, 255, ${alpha})`;
          ctx.beginPath();
          ctx.arc(pt.x, pt.y, 2.2 + (pt.depth + 1) * 1.1, 0, Math.PI * 2);
          ctx.fill();
        });
        ctx.restore();
      };

      const onTick = (time) => renderTelemetry(time);
      gsap.ticker.add(onTick);

      return () => {
        gsap.ticker.remove(onTick);
        window.removeEventListener('resize', resizeCanvas);
        motionTrigger.kill();
      };
    });
  }

  // 2. Intro
  const intro = root.querySelector('.intro');
  if (intro) {
    addResponsiveMotion(intro, cleanups, ({ reduce }, container) => {
      container.querySelectorAll('[data-count]').forEach((el) => {
        animateCounter(el, Number(el.dataset.count));
      });
      if (reduce) return;

      const statementSplit = splitText(container.querySelector('.intro__statement'), 'words');
      gsap.fromTo(
        statementSplit.words,
        { opacity: 0.14 },
        {
          opacity: 1,
          stagger: 0.1,
          ease: 'none',
          scrollTrigger: {
            trigger: '.intro__statement',
            start: 'top 80%',
            end: 'bottom 45%',
            scrub: true,
          },
        }
      );

      gsap.to('.intro__spark', {
        rotation: 360,
        ease: 'none',
        scrollTrigger: {
          trigger: container,
          start: 'top bottom',
          end: 'bottom top',
          scrub: 1,
        },
      });

      revealLines(container.querySelector('.intro__body'));

      gsap.from('.intro__stat', {
        y: 40,
        opacity: 0,
        stagger: 0.12,
        duration: 1,
        scrollTrigger: { trigger: '.intro__stats', start: 'top 88%', once: true },
      });
    });
  }

  // 3. Deal (Services)
  const deal = root.querySelector('.deal');
  if (deal) {
    addResponsiveMotion(deal, cleanups, ({ desktop, reduce }, container) => {
      const cards = gsap.utils.toArray('.deal__card', container);
      const tiltCleanups = cards.map((card) => initTilt(card, card.querySelector('.deal__body'), 6));

      if (reduce) {
        return () => tiltCleanups.forEach((fn) => fn());
      }

      revealLines(container.querySelector('.deal__title'));

      if (desktop) {
        container.style.setProperty('--runway', '250svh');
        const row = container.querySelector('.deal__row');
        const centerOffset = (idx) => {
          const card = cards[idx];
          return row.clientWidth / 2 - (card.offsetLeft + card.offsetWidth / 2);
        };
        const angles = [-11, -4, 4, 11];
        const dealTl = gsap.timeline({
          scrollTrigger: {
            trigger: container,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 1,
            invalidateOnRefresh: true,
            refreshPriority: 7,
          },
        });

        staggerFromTo(
          dealTl,
          cards,
          {
            x: (idx) => centerOffset(idx),
            y: (idx) => 60 + Math.abs(idx - 1.5) * 26,
            rotation: (idx) => angles[idx] ?? 0,
          },
          { x: 0, y: 0, rotation: 0, duration: 0.7, ease: 'power3.inOut' },
          0.06
        );

        dealTl
          .fromTo('.deal__img img', { scale: 1.25 }, { scale: 1, duration: 0.9, ease: 'none' }, 0)
          .to({}, { duration: 0.25 });
      } else {
        container.style.setProperty('--runway', 'auto');
        cards.forEach((card) => {
          gsap.from(card, {
            y: 70,
            opacity: 0,
            duration: 1,
            scrollTrigger: { trigger: card, start: 'top 88%', once: true },
          });
        });
      }

      return () => tiltCleanups.forEach((fn) => fn());
    });
  }

  // 4. Selected work horizontal train
  const train = root.querySelector('.train');
  if (train) {
    let activeIdx = 0;
    let trainTrigger = null;
    const totalCards = train.querySelectorAll('.train__card').length;
    const currentEl = train.querySelector('[data-train-current]');

    const updateCounter = (idx) => {
      activeIdx = idx;
      if (currentEl) {
        currentEl.textContent = String(idx + 1).padStart(2, '0');
      }
    };

    const stepTrain = (dir) => {
      const next = Math.max(0, Math.min(totalCards - 1, activeIdx + dir));
      if (trainTrigger) {
        const y = trainTrigger.start + (trainTrigger.end - trainTrigger.start) * (next / Math.max(totalCards - 1, 1));
        scrollToTarget(y);
      } else {
        train.querySelectorAll('.train__card')[next]?.scrollIntoView({
          behavior: 'smooth',
          inline: 'start',
          block: 'nearest',
        });
        updateCounter(next);
      }
    };

    const ctrlBtns = [...train.querySelectorAll('[data-train-dir]')];
    const handlers = ctrlBtns.map((btn) => {
      const fn = () => stepTrain(Number(btn.dataset.trainDir));
      btn.addEventListener('click', fn);
      return [btn, fn];
    });
    cleanups.push(() => handlers.forEach(([btn, fn]) => btn.removeEventListener('click', fn)));

    addResponsiveMotion(train, cleanups, ({ desktop, reduce }, container) => {
      revealLines(container.querySelector('.train__title'));
      const track = container.querySelector('.train__track');

      if (!desktop || reduce) {
        container.style.setProperty('--runway', 'auto');
        return;
      }

      const maxTravel = () => track.scrollWidth - track.parentElement.clientWidth;
      container.style.setProperty('--runway', `calc(100svh + ${maxTravel()}px)`);

      const trainTl = gsap.timeline({
        scrollTrigger: {
          trigger: container,
          start: 'top top',
          end: 'bottom bottom',
          scrub: 0.8,
          invalidateOnRefresh: true,
          refreshPriority: 5,
          onRefreshInit: () => container.style.setProperty('--runway', `calc(100svh + ${maxTravel()}px)`),
          onUpdate: (self) => {
            updateCounter(Math.min(totalCards - 1, Math.round(self.progress * (totalCards - 1))));
          },
        },
      });

      trainTrigger = trainTl.scrollTrigger ?? null;

      trainTl
        .to(track, { x: () => -maxTravel(), ease: 'none' }, 0)
        .fromTo('.train__card .train__pic img', { xPercent: -8 }, { xPercent: 8, ease: 'none' }, 0)
        .fromTo('.train__bar i', { scaleX: 0 }, { scaleX: 1, ease: 'none' }, 0);

      return () => {
        trainTrigger = null;
      };
    });
  }

  // 5. Process
  const proc = root.querySelector('.proc');
  if (proc) {
    addResponsiveMotion(proc, cleanups, ({ desktop, reduce }, container) => {
      revealLines(container.querySelector('.proc__title'));
      const steps = gsap.utils.toArray('.proc__step', container);

      if (reduce) {
        steps.forEach((step) => step.classList.add('is-on'));
        return;
      }

      gsap.to('.proc__knot img', {
        rotation: 200,
        ease: 'none',
        scrollTrigger: { trigger: container, start: 'top bottom', end: 'bottom top', scrub: 1.2 },
      });

      gsap.to('.proc__knot', {
        yPercent: -6,
        duration: 3,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
      });

      if (!desktop) {
        steps.forEach((step) => {
          ScrollTrigger.create({
            trigger: step,
            start: 'top 70%',
            toggleClass: 'is-on',
            once: true,
          });
        });
        container.style.setProperty('--runway', 'auto');
        return;
      }

      container.style.setProperty('--runway', '320svh');
      gsap
        .timeline({
          scrollTrigger: {
            trigger: container,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 0.8,
            refreshPriority: 4,
            onUpdate: (self) => {
              steps.forEach((step, idx) => {
                step.classList.toggle('is-on', self.progress >= idx / steps.length - 0.02);
              });
            },
          },
        })
        .fromTo('.proc__line i', { scaleY: 0 }, { scaleY: 1, ease: 'none' }, 0)
        .fromTo('.proc__knot', { scale: 0.82 }, { scale: 1.08, ease: 'none' }, 0);
    });
  }

  // 6. Voice (Testimonial)
  const voice = root.querySelector('.voice');
  if (voice) {
    addResponsiveMotion(voice, cleanups, ({ reduce }, container) => {
      if (reduce) return;

      const quoteSplit = splitText(container.querySelector('.voice__quote'), 'words');
      gsap.fromTo(
        quoteSplit.words,
        { opacity: 0.2, y: 8 },
        {
          opacity: 1,
          y: 0,
          stagger: 0.08,
          ease: 'none',
          scrollTrigger: {
            trigger: '.voice__quote',
            start: 'top 80%',
            end: 'bottom 50%',
            scrub: true,
          },
        }
      );

      gsap.from('.voice__mark', {
        scale: 0,
        rotation: -90,
        duration: 1.2,
        ease: 'back.out(1.6)',
        scrollTrigger: { trigger: container, start: 'top 75%', once: true },
      });
    });
  }

  // 7. Latest Journal
  const latest = root.querySelector('.latest');
  if (latest) {
    addResponsiveMotion(latest, cleanups, ({ reduce }, container) => {
      revealLines(container.querySelector('.latest__title'));
      if (reduce) return;

      gsap.from('.post-card', {
        y: 80,
        opacity: 0,
        stagger: 0.12,
        duration: 1.1,
        scrollTrigger: { trigger: '.latest__grid', start: 'top 85%', once: true },
      });
    });
  }

  // 8. AEO FAQ & Solutions Accordion
  initFaqAccordions(root, cleanups);
}
