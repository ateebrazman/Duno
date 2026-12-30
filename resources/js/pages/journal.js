import { ScrollTrigger, addResponsiveMotion, gsap, prefersReducedMotion, revealLines } from '../core/motion';
import { waitForGate } from '../core/loader';
import { bindImages } from '../components/reveal';
import { initPageHead } from '../utilities/pageHead';

function createPostCard(post, big) {
  const card = document.createElement('a');
  card.className = `post-card${big ? ' post-card--big' : ''}`;
  card.href = post.url;
  card.dataset.cursor = 'Read';

  card.innerHTML = `
    <div class="post-card__pic">
      <img src="${post.imageUrl}" alt="" width="1600" height="1200" loading="lazy" decoding="async" draggable="false" />
    </div>
    <div class="post-card__meta">
      <span class="chip"></span>
      <span></span>
    </div>
    <h3></h3>
    ${big ? '<p></p>' : ''}
    <span class="post-card__more">
      Read article
      <svg class="ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
    </span>
  `;

  card.querySelector('img').alt = post.alt || post.title;
  card.querySelector('.chip').textContent = post.tag;
  card.querySelector('.post-card__meta span:last-child').textContent = `${post.formatted_date} · ${post.read} min read`;
  card.querySelector('h3').textContent = post.title;
  if (big) {
    card.querySelector('p').textContent = post.excerpt;
  }
  return card;
}

export function initJournalPage(root, cleanups) {
  initPageHead(root, cleanups);

  const grid = root.querySelector('.jgrid');
  const filterGroup = root.querySelector('[data-journal-filters]');
  const dataEl = root.querySelector('#duno-journal-data');

  if (grid && filterGroup && dataEl) {
    const posts = JSON.parse(dataEl.textContent || '[]');
    let activeTag = grid.dataset.activeTag || 'All';

    const animateGridCards = () => {
      if (prefersReducedMotion()) return;
      const cards = gsap.utils.toArray('.post-card', grid);
      gsap.set(cards, { opacity: 0, y: 80 });
      waitForGate().then(() => {
        ScrollTrigger.batch(cards, {
          start: 'top 92%',
          once: true,
          onEnter: (batch) =>
            gsap.to(batch, {
              opacity: 1,
              y: 0,
              stagger: 0.1,
              duration: 1.1,
              ease: 'expo.out',
            }),
        });
      });
    };

    addResponsiveMotion(grid, cleanups, ({ reduce }) => {
      if (!reduce) animateGridCards();
    });

    const chips = [...filterGroup.querySelectorAll('[data-tag]')];
    const onTagSelect = (tag) => {
      if (tag === activeTag) return;
      activeTag = tag;

      chips.forEach((chip) => {
        const on = chip.dataset.tag === tag;
        chip.classList.toggle('is-on', on);
        chip.setAttribute('aria-pressed', on ? 'true' : 'false');
      });

      const url = new URL(window.location.href);
      if (tag === 'All') {
        url.searchParams.delete('tag');
      } else {
        url.searchParams.set('tag', tag);
      }
      window.history.replaceState(window.history.state, '', url.pathname + url.search);

      const filtered = posts.filter((p) => tag === 'All' || p.tag === tag);
      const [first, ...rest] = filtered;

      grid.innerHTML = '';
      if (first) {
        grid.appendChild(createPostCard(first, true));
      }
      const restWrap = document.createElement('div');
      restWrap.className = 'jgrid__rest';
      rest.forEach((item) => restWrap.appendChild(createPostCard(item, false)));
      grid.appendChild(restWrap);

      bindImages(grid);
      animateGridCards();
      ScrollTrigger.refresh();
    };

    const listeners = chips.map((chip) => {
      const fn = () => onTagSelect(chip.dataset.tag);
      chip.addEventListener('click', fn);
      return [chip, fn];
    });
    cleanups.push(() => listeners.forEach(([chip, fn]) => chip.removeEventListener('click', fn)));
  }

  // Newsletter section
  const news = root.querySelector('.news');
  if (news) {
    addResponsiveMotion(news, cleanups, () => {
      revealLines(news.querySelector('.news__title'));
    });

    const form = news.querySelector('[data-newsletter-form]');
    if (form) {
      const emailInput = form.querySelector('#news-email');
      const submitBtn = form.querySelector('button[type="submit"]');
      const labelSpans = submitBtn?.querySelectorAll('.btn__roll > span') || [];

      const setError = (message) => {
        let errEl = form.querySelector('#news-err');
        if (message) {
          emailInput.setAttribute('aria-invalid', 'true');
          emailInput.setAttribute('aria-describedby', 'news-err');
          if (!errEl) {
            errEl = document.createElement('p');
            errEl.id = 'news-err';
            errEl.className = 'field__err';
            errEl.setAttribute('role', 'alert');
            form.appendChild(errEl);
          }
          errEl.textContent = message;
        } else {
          emailInput.setAttribute('aria-invalid', 'false');
          emailInput.removeAttribute('aria-describedby');
          errEl?.remove();
        }
      };

      const onSubmit = async (event) => {
        event.preventDefault();
        const email = emailInput.value.trim();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
          setError('Enter an email address like name@company.com.');
          return;
        }

        setError('');
        submitBtn.disabled = true;
        labelSpans.forEach((span) => {
          span.textContent = 'Joining…';
        });

        try {
          const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
          const response = await fetch(form.action, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              Accept: 'application/json',
              'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ email }),
          });

          if (!response.ok) {
            const payload = await response.json().catch(() => null);
            const msg = payload?.errors?.email?.[0] || 'Enter an email address like name@company.com.';
            setError(msg);
            submitBtn.disabled = false;
            labelSpans.forEach((span) => {
              span.textContent = 'Subscribe';
            });
            return;
          }

          await new Promise((r) => setTimeout(r, 600));
          const doneEl = document.createElement('p');
          doneEl.className = 'news__done';
          doneEl.setAttribute('role', 'status');
          doneEl.textContent = 'You are on the list. The next cut lands on the first Monday of the month.';
          form.replaceWith(doneEl);
        } catch {
          setError('Something went wrong. Please try again.');
          submitBtn.disabled = false;
          labelSpans.forEach((span) => {
            span.textContent = 'Subscribe';
          });
        }
      };

      form.addEventListener('submit', onSubmit);
      cleanups.push(() => form.removeEventListener('submit', onSubmit));
    }
  }
}
