import { EASE, gsap, setScrollLocked } from '../core/motion';

export function initReel() {
  const dialog = document.querySelector('dialog.reel');
  if (!dialog) return;

  const frame = dialog.querySelector('.reel__frame');
  const video = dialog.querySelector('video');
  const closeBtn = dialog.querySelector('.reel__close');

  const open = () => {
    if (dialog.open) return;
    dialog.showModal();
    setScrollLocked(true);
    gsap.fromTo(
      frame,
      { scale: 0.86, opacity: 0, y: 40 },
      { scale: 1, opacity: 1, y: 0, duration: 0.9, ease: EASE.out }
    );
    video.currentTime = 0;
    video.play().catch(() => {});
  };

  const close = () => {
    if (!dialog.open) return;
    video.pause();
    gsap.to(frame, {
      scale: 0.92,
      opacity: 0,
      duration: 0.4,
      ease: 'power3.in',
      onComplete: () => {
        dialog.close();
        setScrollLocked(false);
      },
    });
  };

  video.addEventListener('error', () => {
    video.classList.add('is-off');
  });

  closeBtn?.addEventListener('click', close);
  dialog.addEventListener('cancel', (event) => {
    event.preventDefault();
    close();
  });
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) close();
  });

  document.addEventListener('click', (event) => {
    if (event.target?.closest?.('[data-open-reel]')) {
      open();
    }
  });
}
