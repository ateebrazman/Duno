import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { Flip } from 'gsap/Flip';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger, SplitText, Flip);
gsap.defaults({ ease: 'power3.out', duration: 1 });
ScrollTrigger.config({ ignoreMobileResize: true });

export { gsap, ScrollTrigger, SplitText, Flip };

export const EASE = {
  out: 'expo.out',
  inOut: 'expo.inOut',
  soft: 'power3.out',
};

export const prefersReducedMotion = () =>
  window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export const hasFinePointer = () =>
  window.matchMedia('(hover: hover) and (pointer: fine)').matches;

let lenisInstance = null;

export function initLenis() {
  if (prefersReducedMotion() || lenisInstance) {
    return lenisInstance;
  }

  lenisInstance = new Lenis({
    lerp: 0.085,
    wheelMultiplier: 0.95,
    touchMultiplier: 1.4,
  });

  document.documentElement.classList.add('lenis');
  lenisInstance.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((time) => {
    lenisInstance?.raf(time * 1000);
  });
  gsap.ticker.lagSmoothing(0);

  return lenisInstance;
}

export function resetScroll() {
  if (lenisInstance) {
    lenisInstance.resize();
    lenisInstance.scrollTo(0, { immediate: true, force: true });
  } else {
    window.scrollTo(0, 0);
  }
}

export function scrollToTarget(target, offset = 0) {
  if (lenisInstance) {
    lenisInstance.scrollTo(target, { offset, duration: 1.4 });
  } else if (typeof target === 'number') {
    window.scrollTo({ top: target, behavior: 'smooth' });
  } else if (target) {
    target.scrollIntoView({ behavior: 'smooth' });
  }
}

export function setScrollLocked(locked) {
  if (locked) {
    lenisInstance?.stop();
  } else {
    lenisInstance?.start();
  }
  document.documentElement.classList.toggle('is-locked', Boolean(locked));
}

export function splitText(element, type = 'lines,words,chars') {
  return SplitText.create(element, {
    type,
    ...(type.includes('lines') ? { mask: 'lines' } : {}),
    linesClass: 'sl',
    wordsClass: 'sw',
    charsClass: 'sc',
    aria: 'auto',
  });
}

export function staggerFromTo(tl, targets, fromVars, toVars, stagger, startTime = 0) {
  targets.forEach((target, index) => {
    const resolvedFrom = {};
    const resolvedTo = { ...toVars, immediateRender: true };

    for (const [key, val] of Object.entries(fromVars)) {
      resolvedFrom[key] = typeof val === 'function' ? () => val(index, target) : val;
    }

    tl.fromTo(target, resolvedFrom, resolvedTo, startTime + index * stagger);
  });

  return tl;
}

export function revealLines(element, delay = 0) {
  if (!element) return;
  const split = splitText(element, 'lines');
  gsap.from(split.lines, {
    yPercent: 110,
    duration: 1.1,
    ease: EASE.out,
    stagger: 0.08,
    delay,
    scrollTrigger: { trigger: element, start: 'top 85%', once: true },
  });
}

export function animateCounter(element, target, { decimals = target % 1 ? 1 : 0, start = 'top 85%' } = {}) {
  const state = { value: 0 };
  element.textContent = (0).toFixed(decimals);

  gsap.to(state, {
    value: target,
    duration: 1.8,
    ease: 'power2.out',
    scrollTrigger: { trigger: element, start, once: true },
    onUpdate: () => {
      element.textContent = state.value.toFixed(decimals);
    },
  });
}

export function initMagnetic(element, strength = 0.24) {
  if (!element || !hasFinePointer() || prefersReducedMotion()) {
    return () => {};
  }

  const inner = element.querySelector('[data-mag-inner]');
  const xTo = gsap.quickTo(element, 'x', { duration: 0.34, ease: 'power3.out' });
  const yTo = gsap.quickTo(element, 'y', { duration: 0.34, ease: 'power3.out' });
  const innerX = inner ? gsap.quickTo(inner, 'x', { duration: 0.34, ease: 'power3.out' }) : null;
  const innerY = inner ? gsap.quickTo(inner, 'y', { duration: 0.34, ease: 'power3.out' }) : null;

  const onMove = (event) => {
    const rect = element.getBoundingClientRect();
    const dx = event.clientX - (rect.left + rect.width / 2);
    const dy = event.clientY - (rect.top + rect.height / 2);
    xTo(dx * strength);
    yTo(dy * strength);
    innerX?.(dx * strength * 0.38);
    innerY?.(dy * strength * 0.38);
  };

  const onLeave = () => {
    gsap.to([element, inner].filter(Boolean), {
      x: 0,
      y: 0,
      duration: 0.68,
      ease: 'elastic.out(1, 0.48)',
    });
  };

  element.addEventListener('pointermove', onMove);
  element.addEventListener('pointerleave', onLeave);

  return () => {
    element.removeEventListener('pointermove', onMove);
    element.removeEventListener('pointerleave', onLeave);
  };
}

export function initTilt(container, target, maxDeg = 7) {
  if (!container || !target || !hasFinePointer() || prefersReducedMotion()) {
    return () => {};
  }

  const rotX = gsap.quickTo(target, 'rotationX', { duration: 0.7, ease: 'power3.out' });
  const rotY = gsap.quickTo(target, 'rotationY', { duration: 0.7, ease: 'power3.out' });
  gsap.set(target, { transformPerspective: 900 });

  const onMove = (event) => {
    const rect = container.getBoundingClientRect();
    rotY(((event.clientX - rect.left) / rect.width - 0.5) * maxDeg * 2);
    rotX(-((event.clientY - rect.top) / rect.height - 0.5) * maxDeg * 2);
  };

  const onLeave = () => {
    rotX(0);
    rotY(0);
  };

  container.addEventListener('pointermove', onMove);
  container.addEventListener('pointerleave', onLeave);

  return () => {
    container.removeEventListener('pointermove', onMove);
    container.removeEventListener('pointerleave', onLeave);
  };
}

export function addResponsiveMotion(root, cleanups, callback) {
  if (!root) return;
  const mm = gsap.matchMedia(root);
  mm.add(
    {
      desktop: '(min-width: 821px)',
      mobile: '(max-width: 820px)',
      reduce: '(prefers-reduced-motion: reduce)',
    },
    (context) => callback(context.conditions, root)
  );
  cleanups.push(() => mm.revert());
}
