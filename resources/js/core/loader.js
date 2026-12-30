import { EASE, gsap, prefersReducedMotion, resetScroll, setScrollLocked, splitText } from './motion';

let gateResolver = null;
let gatePromise = Promise.resolve();

export function createGate() {
  gatePromise = new Promise((resolve) => {
    gateResolver = resolve;
  });

  return () => {
    gateResolver?.();
    gateResolver = null;
  };
}

export function waitForGate() {
  return gatePromise;
}

export function initLoader() {
  const loader = document.querySelector('.loader');
  const openGate = createGate();

  if (!loader) {
    openGate();
    return;
  }

  if (prefersReducedMotion()) {
    loader.remove();
    openGate();
    return;
  }

  setScrollLocked(true);

  const numEl = loader.querySelector('.loader__num');
  const fillEl = loader.querySelector('.loader__fill');
  const wordEl = loader.querySelector('.loader__word');
  const split = splitText(wordEl, 'chars');
  const counter = { value: 0 };
  let assetsReady = false;

  Promise.all([
    document.fonts?.ready,
    new Promise((resolve) => {
      if (document.readyState === 'complete') {
        resolve();
      } else {
        window.addEventListener('load', resolve, { once: true });
      }
    }),
  ]).then(() => {
    assetsReady = true;
  });

  const tl = gsap.timeline();
  tl.from(split.chars, {
    yPercent: 110,
    stagger: 0.04,
    duration: 0.9,
    ease: EASE.out,
  })
    .to(
      counter,
      {
        value: 86,
        duration: 1.1,
        ease: 'power2.inOut',
        onUpdate: () => {
          numEl.textContent = String(Math.round(counter.value));
          gsap.set(fillEl, { scaleX: counter.value / 100 });
        },
      },
      0.1
    )
    .add(() => {
      const finish = () => {
        gsap
          .timeline()
          .to(counter, {
            value: 100,
            duration: 0.35,
            ease: 'power2.out',
            onUpdate: () => {
              numEl.textContent = String(Math.round(counter.value));
              gsap.set(fillEl, { scaleX: counter.value / 100 });
            },
          })
          .to(
            split.chars,
            {
              yPercent: -110,
              stagger: 0.03,
              duration: 0.6,
              ease: 'power3.in',
            },
            '+=0.1'
          )
          .to('.loader__meta', { opacity: 0, duration: 0.3 }, '<')
          .to(loader, { yPercent: -100, duration: 1, ease: EASE.inOut }, '-=0.2')
          .add(() => {
            setScrollLocked(false);
            resetScroll();
            openGate();
          }, '-=0.6')
          .add(() => {
            loader.remove();
          });
      };

      const checkReady = () => {
        if (assetsReady) {
          finish();
        } else {
          gsap.delayedCall(0.1, checkReady);
        }
      };

      checkReady();
    });
}
