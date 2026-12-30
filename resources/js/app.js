import { ScrollTrigger, initLenis } from './core/motion';
import { initLoader } from './core/loader';
import { initRouter } from './core/router';
import { initHeader, refreshHeaderScroll, syncHeaderActive } from './components/header';
import { initMenu } from './components/menu';
import { initReel } from './components/reel';
import { initCursor } from './components/cursor';
import { initMarquees } from './components/marquee';
import { initFaqAccordions } from './components/faq';
import { bindImages, initMagneticButtons, initReveals } from './components/reveal';
import { initFooter, refreshFooter } from './components/footer';
import { initPageHead } from './utilities/pageHead';
import { bindAnalyticsClicks } from './utilities/analytics';
import { initHomePage } from './pages/home';
import { initAboutPage } from './pages/about';
import { initServicesPage } from './pages/services';
import { initWorkPage } from './pages/work';
import { initProjectPage } from './pages/project';
import { initJournalPage } from './pages/journal';
import { initPostPage } from './pages/post';
import { initContactPage } from './pages/contact';
import { initNotFoundPage } from './pages/notfound';

function initStandardSeoPage(root, cleanups) {
  initPageHead(root, cleanups);
  initFaqAccordions(root, cleanups);
}

const PAGE_INITS = {
  home: initHomePage,
  about: initAboutPage,
  services: initServicesPage,
  service: initStandardSeoPage,
  solutions: initStandardSeoPage,
  solution: initStandardSeoPage,
  team: initStandardSeoPage,
  legal: initStandardSeoPage,
  work: initWorkPage,
  project: initProjectPage,
  journal: initJournalPage,
  post: initPostPage,
  contact: initContactPage,
  notfound: initNotFoundPage,
};

let pageCleanups = [];

function destroyPage() {
  pageCleanups.forEach((fn) => {
    try {
      fn();
    } catch {
      // Ignore cleanup errors
    }
  });
  pageCleanups = [];
}

function mountPage(mainEl, pageKey) {
  bindImages(mainEl);
  initReveals(mainEl, pageCleanups);
  initMarquees(mainEl, cleanupsFallback(pageCleanups));
  initMagneticButtons(mainEl, pageCleanups);

  const pageInit = PAGE_INITS[pageKey] ?? initNotFoundPage;
  pageInit(mainEl, pageCleanups);

  refreshHeaderScroll();
  syncHeaderActive(pageKey);
}

function cleanupsFallback(list) {
  return list;
}

if ('scrollRestoration' in window.history) {
  window.history.scrollRestoration = 'manual';
}

initLenis();
initHeader();
initMagneticButtons(document.querySelector('header.hdr'));
const menuControl = initMenu();
initReel();
initCursor();
initLoader();
initFooter();
bindAnalyticsClicks();

const initialMain = document.querySelector('main#main');
if (initialMain) {
  mountPage(initialMain, initialMain.dataset.page || 'home');
}

initRouter({
  onBeforeSwap: () => {
    menuControl?.close?.();
    destroyPage();
  },
  onAfterSwap: (newMain, nextPageKey) => {
    mountPage(newMain, nextPageKey);
    refreshFooter();
  },
});

const refreshAll = () => ScrollTrigger.refresh();
window.addEventListener('load', refreshAll);
document.fonts?.ready.then(refreshAll);
