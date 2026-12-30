import { gsap, hasFinePointer, prefersReducedMotion } from '../core/motion';

export function initCursor() {
  if (!hasFinePointer() || prefersReducedMotion()) return;

  const ring = document.querySelector('.cursor-ring');
  const dot = document.querySelector('.cursor-dot');
  if (!ring || !dot) return;

  const ringText = ring.querySelector('span');
  document.documentElement.classList.add('has-cursor');

  const dotX = gsap.quickTo(dot, 'x', { duration: 0.08, ease: 'power3.out' });
  const dotY = gsap.quickTo(dot, 'y', { duration: 0.08, ease: 'power3.out' });
  const ringX = gsap.quickTo(ring, 'x', { duration: 0.36, ease: 'power3.out' });
  const ringY = gsap.quickTo(ring, 'y', { duration: 0.36, ease: 'power3.out' });

  let lastTarget = null;
  let lastX = -1;
  let lastY = -1;
  let syncRaf = 0;

  const interactiveSelector = '[data-cursor], a, button, input, textarea, select, label';

  function applyTarget(target) {
    const validTarget = target && target.isConnected && !target.disabled ? target : null;
    if (validTarget === lastTarget) return;
    lastTarget = validTarget;

    const label = validTarget?.getAttribute('data-cursor') ?? '';
    if (ringText) ringText.textContent = label;

    const isField = Boolean(validTarget?.matches('input, textarea, select'));
    ring.classList.toggle('is-label', Boolean(label));
    ring.classList.toggle('is-link', Boolean(validTarget) && !label && !isField);
    ring.classList.toggle('is-field', isField);
  }

  function syncFromPoint() {
    syncRaf = 0;
    if (lastX < 0 || lastY < 0) {
      applyTarget(null);
      return;
    }
    const el = document.elementFromPoint(lastX, lastY);
    applyTarget(el?.closest?.(interactiveSelector) ?? null);
  }

  function scheduleSync() {
    if (syncRaf) return;
    syncRaf = requestAnimationFrame(syncFromPoint);
  }

  window.addEventListener('pointermove', (event) => {
    lastX = event.clientX;
    lastY = event.clientY;
    dotX(lastX);
    dotY(lastY);
    ringX(lastX);
    ringY(lastY);

    const target = event.target?.closest?.(interactiveSelector) ?? null;
    applyTarget(target);
  });

  window.addEventListener('scroll', () => {
    if (lastTarget) scheduleSync();
  }, { passive: true });

  window.addEventListener('click', (event) => {
    lastX = event.clientX;
    lastY = event.clientY;
    ring.classList.remove('is-down');
    scheduleSync();
    setTimeout(scheduleSync, 120);
    setTimeout(scheduleSync, 420);
  }, { passive: true });

  window.addEventListener('submit', () => {
    ring.classList.remove('is-down');
    scheduleSync();
    setTimeout(scheduleSync, 150);
    setTimeout(scheduleSync, 450);
  }, { passive: true });

  window.addEventListener('duno:page-enter', () => {
    ring.classList.remove('is-down');
    applyTarget(null);
  });

  document.addEventListener('pointerleave', () => {
    gsap.to([dot, ring], { opacity: 0, duration: 0.3 });
    applyTarget(null);
  });

  document.addEventListener('pointerenter', () => {
    gsap.to([dot, ring], { opacity: 1, duration: 0.3 });
  });

  window.addEventListener('pointerdown', (event) => {
    lastX = event.clientX;
    lastY = event.clientY;
    ring.classList.add('is-down');
  });
  window.addEventListener('pointerup', () => ring.classList.remove('is-down'));
}
