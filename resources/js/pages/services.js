import { EASE, ScrollTrigger, addResponsiveMotion, gsap, initTilt, revealLines, scrollToTarget } from '../core/motion';
import { waitForGate } from '../core/loader';
import { initPageHead } from '../utilities/pageHead';
import { initFaqAccordions } from '../components/faq';

export function initServicesPage(root, cleanups) {
  initPageHead(root, cleanups);

  const crafts = root.querySelector('.crafts');
  if (crafts) {
    const pics = [...crafts.querySelectorAll('.crafts__pic')];
    const countEl = crafts.querySelector('[data-craft-no]');
    const focusService = crafts.dataset.focusService || new URLSearchParams(window.location.search).get('s');

    const setActiveCraft = (activeIdx) => {
      pics.forEach((pic, idx) => {
        pic.classList.toggle('is-on', idx === activeIdx);
        pic.classList.toggle('is-past', idx < activeIdx);
      });
      if (countEl) {
        countEl.textContent = `0${activeIdx + 1}`;
      }
    };

    if (focusService) {
      const targetEl = document.getElementById(`craft-${focusService}`);
      if (targetEl) {
        waitForGate().then(() => gsap.delayedCall(0.2, () => scrollToTarget(targetEl, -100)));
      }
    }

    addResponsiveMotion(crafts, cleanups, ({ desktop, reduce }, container) => {
      const items = gsap.utils.toArray('.craft', container);
      items.forEach((item, idx) => {
        ScrollTrigger.create({
          trigger: item,
          start: 'top 55%',
          end: 'bottom 55%',
          onToggle: (self) => {
            if (self.isActive) setActiveCraft(idx);
          },
        });
      });

      if (reduce) return;

      items.forEach((item) => {
        gsap.from(
          item.querySelectorAll('.craft__no, h2, .craft__body, .craft__items li, .craft__mob'),
          {
            y: 40,
            opacity: 0,
            stagger: 0.06,
            duration: 1,
            scrollTrigger: { trigger: item, start: 'top 80%', once: true },
          }
        );
      });

      if (desktop) {
        gsap.fromTo(
          '.crafts__pics',
          { yPercent: 4 },
          {
            yPercent: -4,
            ease: 'none',
            scrollTrigger: { trigger: container, start: 'top bottom', end: 'bottom top', scrub: true },
          }
        );
      }
    });
  }

  const plans = root.querySelector('.plans');
  if (plans) {
    const grid = plans.querySelector('[data-plans-grid]');
    const catalogScript = plans.querySelector('[data-plans-catalog]');
    const catTabs = [...plans.querySelectorAll('[data-plan-cat]')];
    const modeBtns = [...plans.querySelectorAll('[data-plan-mode]')];
    const contactBase = plans.dataset.planContactBase || '/contact';

    let catalog = [];
    try {
      catalog = JSON.parse(catalogScript?.textContent || '[]');
    } catch {
      catalog = [];
    }

    let currentCat = catTabs.find((t) => t.classList.contains('is-on'))?.dataset.planCat || catalog[0]?.id || 'static';
    let currentMode = modeBtns.find((b) => b.classList.contains('is-on'))?.dataset.planMode || 'standard';

    const renderPlans = (animate = true) => {
      const category = catalog.find((c) => c.id === currentCat);
      if (!category || !grid) return;

      const slots = [...grid.querySelectorAll('[data-plan-slot]')];
      const applyData = () => {
        (category.plans || []).forEach((plan, idx) => {
          const card = slots[idx];
          if (!card) return;

          const tierEl = card.querySelector('[data-plan-tier]');
          const nameEl = card.querySelector('[data-plan-name]');
          const descEl = card.querySelector('[data-plan-desc]');
          const priceEl = card.querySelector('[data-plan-price]');
          const periodEl = card.querySelector('[data-plan-period]');
          const delEl = card.querySelector('[data-plan-delivery]');
          const scopeEl = card.querySelector('[data-plan-scope]');
          const listEl = card.querySelector('[data-plan-features]');
          const ctaEl = card.querySelector('[data-plan-cta]');

          if (tierEl) tierEl.textContent = plan.tier || '';
          if (nameEl) nameEl.textContent = plan.name || '';
          if (descEl) descEl.textContent = plan.desc || '';
          if (priceEl) priceEl.textContent = currentMode === 'managed' ? plan.price_mng : plan.price_std;
          if (periodEl) periodEl.textContent = currentMode === 'managed' ? plan.period_mng : plan.period_std;
          if (delEl) delEl.textContent = plan.delivery || '';
          if (scopeEl) scopeEl.textContent = plan.scope || '';

          if (listEl && Array.isArray(plan.features)) {
            const templateSvg = listEl.querySelector('li svg')?.cloneNode(true);
            const items = plan.features.map((feat) => {
              const li = document.createElement('li');
              if (templateSvg) li.appendChild(templateSvg.cloneNode(true));
              const span = document.createElement('span');
              span.textContent = feat;
              li.appendChild(span);
              return li;
            });
            listEl.replaceChildren(...items);
          }

          if (ctaEl) {
            const sep = contactBase.includes('?') ? '&' : '?';
            ctaEl.setAttribute('href', `${contactBase}${sep}plan=${encodeURIComponent(plan.id)}&mode=${encodeURIComponent(currentMode)}`);
            ctaEl.querySelectorAll('.btn__roll > span').forEach((s) => {
              s.textContent = plan.cta || 'Choose Plan';
            });
          }
        });
      };

      if (animate) {
        gsap.to(slots, {
          opacity: 0.35,
          y: 8,
          duration: 0.16,
          ease: 'power2.out',
          onComplete: () => {
            applyData();
            gsap.to(slots, { opacity: 1, y: 0, duration: 0.28, stagger: 0.04, ease: EASE.out });
          },
        });
      } else {
        applyData();
      }
    };

    const onCatClick = (tab) => {
      const next = tab.dataset.planCat;
      if (!next || next === currentCat) return;
      currentCat = next;
      catTabs.forEach((t) => {
        const active = t === tab;
        t.classList.toggle('is-on', active);
        t.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      renderPlans(true);
    };

    const onModeClick = (btn) => {
      const next = btn.dataset.planMode;
      if (!next || next === currentMode) return;
      currentMode = next;
      modeBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-on', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      renderPlans(false);
    };

    catTabs.forEach((tab) => tab.addEventListener('click', () => onCatClick(tab)));
    modeBtns.forEach((btn) => btn.addEventListener('click', () => onModeClick(btn)));

    if (window.location.hash === '#plans') {
      waitForGate().then(() => gsap.delayedCall(0.15, () => scrollToTarget(plans, -90)));
    }

    addResponsiveMotion(plans, cleanups, ({ reduce }, container) => {
      revealLines(container.querySelector('.plans__title'));
      const cards = gsap.utils.toArray('.plan', container);
      const tiltCleanups = cards.map((card) => initTilt(card, card.querySelector('.plan__body'), 4));

      if (!reduce) {
        gsap.from(cards, {
          y: 80,
          opacity: 0,
          rotation: (idx) => (idx - 1) * 3,
          stagger: 0.12,
          duration: 1.2,
          ease: EASE.out,
          scrollTrigger: { trigger: '.plans__grid', start: 'top 85%', once: true },
        });
      }

      return () => tiltCleanups.forEach((fn) => fn());
    });
  }

  initFaqAccordions(root, cleanups);
}
