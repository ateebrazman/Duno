import { EASE, gsap, setScrollLocked } from '../core/motion';

const FOCUSABLE = 'a[href], button:not([disabled]), input, textarea, select, [tabindex]:not([tabindex="-1"])';

export function initMenu() {
  const menu = document.querySelector('.menu');
  const openBtn = document.querySelector('.hdr__menu');
  const closeBtn = menu?.querySelector('.menu__close');
  if (!menu || !openBtn || !closeBtn) return;

  let isOpen = false;
  let activeTimeline = null;
  let lastFocused = null;
  const previewImgs = [...menu.querySelectorAll('.menu__preview img')];
  const links = [...menu.querySelectorAll('.menu__link')];

  const setBehindInert = (inert) => {
    ['.page', '.hdr', '.ftr'].forEach((selector) => {
      document.querySelectorAll(selector).forEach((el) => {
        el.inert = inert;
      });
    });
  };

  const setPreview = (idx) => {
    previewImgs.forEach((img, i) => {
      img.classList.toggle('is-on', i === idx);
    });
  };

  const onKeydown = (event) => {
    if (!isOpen) return;
    if (event.key === 'Escape') {
      close();
      return;
    }
    if (event.key !== 'Tab') return;

    const focusables = [...menu.querySelectorAll(FOCUSABLE)];
    const first = focusables[0];
    const last = focusables[focusables.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last?.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first?.focus();
    }
  };

  const open = () => {
    if (isOpen) return;
    isOpen = true;
    activeTimeline?.kill();
    lastFocused = document.activeElement;
    menu.hidden = false;
    setScrollLocked(true);
    setBehindInert(true);
    closeBtn.focus();
    document.addEventListener('keydown', onKeydown);

    activeTimeline = gsap.timeline();
    activeTimeline
      .fromTo(
        menu,
        { clipPath: 'inset(0% 0% 100% 0%)' },
        { clipPath: 'inset(0% 0% 0% 0%)', duration: 0.9, ease: EASE.inOut }
      )
      .fromTo(
        menu.querySelectorAll('.menu__link span'),
        { yPercent: 110 },
        { yPercent: 0, stagger: 0.05, duration: 0.9, ease: EASE.out },
        0.35
      )
      .fromTo(
        menu.querySelectorAll('.menu__foot > *, .menu__preview'),
        { opacity: 0, y: 20 },
        { opacity: 1, y: 0, stagger: 0.06, duration: 0.7 },
        0.55
      );
  };

  const close = () => {
    if (!isOpen) return;
    isOpen = false;
    activeTimeline?.kill();
    document.removeEventListener('keydown', onKeydown);
    setBehindInert(false);
    setScrollLocked(false);
    lastFocused?.focus?.();

    activeTimeline = gsap.to(menu, {
      clipPath: 'inset(0% 0% 100% 0%)',
      duration: 0.7,
      ease: EASE.inOut,
      onComplete: () => {
        menu.hidden = true;
      },
    });
  };

  openBtn.addEventListener('click', open);
  closeBtn.addEventListener('click', close);

  links.forEach((link, idx) => {
    link.addEventListener('click', close);
    link.addEventListener('pointerenter', () => {
      const targetIdx = Number(link.dataset.previewIndex ?? idx % Math.max(previewImgs.length, 1));
      setPreview(targetIdx);
    });
  });

  return { close };
}
