import { Flip, ScrollTrigger, addResponsiveMotion, gsap, prefersReducedMotion } from '../core/motion';
import { waitForGate } from '../core/loader';
import { bindImages } from '../components/reveal';
import { initPageHead } from '../utilities/pageHead';

function createProjectCard(project, tall) {
  const card = document.createElement('a');
  card.className = `pcard${tall ? ' pcard--tall' : ''}`;
  card.href = project.url;
  card.dataset.cursor = 'View';
  card.dataset.flipId = project.slug;

  card.innerHTML = `
    <div class="pcard__pic">
      <img src="${project.imageUrl}" alt="" width="1600" height="1200" loading="lazy" decoding="async" draggable="false" />
      <span class="pcard__tag"></span>
      <span class="pcard__go" aria-hidden="true">
        <svg class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
      </span>
    </div>
    <div class="pcard__meta">
      <span class="pcard__no">0${project.index + 1}</span>
      <h3></h3>
      <span class="pcard__year">${project.year}</span>
    </div>
  `;

  card.querySelector('img').alt = project.alt || `${project.title}, ${project.kind}`;
  card.querySelector('.pcard__tag').textContent = project.kind;
  card.querySelector('h3').textContent = project.title;
  return card;
}

export function initWorkPage(root, cleanups) {
  initPageHead(root, cleanups);

  const grid = root.querySelector('.wgrid');
  const filterGroup = root.querySelector('[data-work-filters]');
  const dataEl = root.querySelector('#duno-work-data');
  if (!grid || !filterGroup || !dataEl) return;

  const projects = JSON.parse(dataEl.textContent || '[]');
  let activeCat = grid.dataset.activeCat || 'all';
  const colA = grid.querySelector('.wgrid__col--a');
  const colB = grid.querySelector('.wgrid__col--b');

  addResponsiveMotion(grid, cleanups, ({ desktop, reduce }, container) => {
    if (reduce) return;

    const cards = gsap.utils.toArray('.pcard', container);
    gsap.set(cards, { opacity: 0, y: 100 });
    waitForGate().then(() => {
      ScrollTrigger.batch(cards, {
        start: 'top 92%',
        once: true,
        onEnter: (batch) =>
          gsap.to(batch, {
            opacity: 1,
            y: 0,
            stagger: 0.12,
            duration: 1.2,
            ease: 'expo.out',
          }),
      });
    });

    if (desktop) {
      gsap.to('.wgrid__col--b', {
        y: -120,
        ease: 'none',
        scrollTrigger: { trigger: '.wgrid', start: 'top bottom', end: 'bottom top', scrub: true },
      });
    }
  });

  const chips = [...filterGroup.querySelectorAll('[data-cat]')];
  const onFilter = (nextCat) => {
    if (nextCat === activeCat) return;
    activeCat = nextCat;

    chips.forEach((chip) => {
      const on = chip.dataset.cat === nextCat;
      chip.classList.toggle('is-on', on);
      chip.setAttribute('aria-pressed', on ? 'true' : 'false');
    });

    const url = new URL(window.location.href);
    if (nextCat === 'all') {
      url.searchParams.delete('cat');
    } else {
      url.searchParams.set('cat', nextCat);
    }
    window.history.replaceState(window.history.state, '', url.pathname + url.search);

    const state = prefersReducedMotion() ? null : Flip.getState('.pcard');

    const filtered = projects.filter((p) => nextCat === 'all' || p.category === nextCat);
    colA.innerHTML = '';
    colB.innerHTML = '';

    filtered.forEach((proj, idx) => {
      if (idx % 2 === 0) {
        colA.appendChild(createProjectCard(proj, false));
      } else {
        colB.appendChild(createProjectCard(proj, true));
      }
    });

    bindImages(grid);

    if (state) {
      gsap.set('.pcard', { opacity: 1, y: 0 });
      Flip.from(state, {
        duration: 0.9,
        ease: 'expo.inOut',
        absolute: true,
        scale: true,
        stagger: 0.03,
        onEnter: (els) =>
          gsap.fromTo(els, { opacity: 0, scale: 0.85 }, { opacity: 1, scale: 1, duration: 0.8, delay: 0.2 }),
        onLeave: (els) => gsap.to(els, { opacity: 0, scale: 0.85, duration: 0.5 }),
        onComplete: () => ScrollTrigger.refresh(),
      });
    } else {
      ScrollTrigger.refresh();
    }
  };

  const listeners = chips.map((chip) => {
    const fn = () => onFilter(chip.dataset.cat);
    chip.addEventListener('click', fn);
    return [chip, fn];
  });
  cleanups.push(() => listeners.forEach(([chip, fn]) => chip.removeEventListener('click', fn)));
}
