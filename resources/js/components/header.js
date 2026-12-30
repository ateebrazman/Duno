import { ScrollTrigger, gsap } from '../core/motion';

let toneTriggers = [];
let scrollDirectionTrigger = null;

export function syncHeaderActive(pageKey) {
  const navId = matchNavId(pageKey);
  const nav = document.querySelector('.nav');

  function matchNavId(key) {
    if (key === 'project') return 'work';
    if (key === 'post') return 'journal';
    if (key === 'service' || key === 'solutions' || key === 'solution') return 'services';
    if (key === 'team') return 'about';
    return key;
  }

  if (nav) {
    nav.querySelectorAll('.nav__link').forEach((link) => {
      const isActive = link.dataset.navId === navId;
      link.classList.toggle('is-active', isActive);
      if (isActive) {
        link.setAttribute('aria-current', 'page');
      } else {
        link.removeAttribute('aria-current');
      }
    });
    positionNavBar(false);
  }

  document.querySelectorAll('.menu__link').forEach((link) => {
    link.classList.toggle('is-active', link.dataset.navId === navId);
  });
}

export function positionNavBar(immediate = true) {
  const nav = document.querySelector('.nav');
  const bar = nav?.querySelector('.nav__bar');
  if (!nav || !bar) return;

  const activeLink = nav.querySelector('.nav__link.is-active');
  if (!activeLink) {
    gsap.to(bar, { opacity: 0, duration: immediate ? 0 : 0.3 });
    return;
  }

  const linkRect = activeLink.getBoundingClientRect();
  const navRect = nav.getBoundingClientRect();

  gsap.to(bar, {
    x: linkRect.left - navRect.left + linkRect.width / 2 - 9,
    opacity: 1,
    duration: immediate ? 0 : 0.55,
    ease: 'expo.out',
  });
}

export function refreshHeaderScroll() {
  const header = document.querySelector('.hdr');
  if (!header) return;

  toneTriggers.forEach((st) => st.kill());
  toneTriggers = [];
  scrollDirectionTrigger?.kill();
  scrollDirectionTrigger = null;

  header.classList.remove('is-dark', 'is-hidden');

  toneTriggers = [...document.querySelectorAll('[data-tone="dark"]')].map((section) => {
    const rect = section.getBoundingClientRect();
    if (rect.top <= 40 && rect.bottom >= 40) {
      header.classList.add('is-dark');
    }

    return ScrollTrigger.create({
      trigger: section,
      start: 'top 40px',
      end: 'bottom 40px',
      toggleClass: { targets: header, className: 'is-dark' },
    });
  });

  let prevScroll = 0;
  scrollDirectionTrigger = ScrollTrigger.create({
    start: 0,
    end: 'max',
    onUpdate: (self) => {
      const current = self.scroll();
      const locked = document.documentElement.classList.contains('is-locked');
      header.classList.toggle('is-hidden', current > 160 && current > prevScroll && !locked);
      header.classList.toggle('is-scrolled', current > 40);
      prevScroll = current;
    },
  });
}

export function initHeader() {
  positionNavBar(true);
  window.addEventListener('resize', () => positionNavBar(true));
  document.fonts?.ready.then(() => positionNavBar(true));
  refreshHeaderScroll();
}
