import { EASE, addResponsiveMotion, gsap, scrollToTarget, splitText } from '../core/motion';
import { waitForGate } from '../core/loader';
import { trackEvent } from '../utilities/analytics';

const FIELD_LABELS = {
  name: 'Full name',
  email: 'Email address',
  needs: 'Required service',
  message: 'Project requirements',
};

function validateContact(values) {
  const errors = {};
  if (values.name.trim().length < 2) errors.name = 'Tell us your name.';
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(values.email.trim())) {
    errors.email = 'Enter an email address like name@company.com.';
  }
  if (!values.needs.length) errors.needs = 'Pick at least one service you need.';
  if (values.message.trim().length < 10) {
    errors.message = 'Please share a brief note about the project (10+ characters).';
  }
  return errors;
}

async function refreshCsrfToken() {
  try {
    const res = await fetch('/contact', { headers: { Accept: 'text/html' } });
    if (!res.ok) return null;
    const html = await res.text();
    const doc = new DOMParser().parseFromString(html, 'text/html');
    const freshToken = doc.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (freshToken) {
      document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', freshToken);
      document.querySelectorAll('input[name="_token"]').forEach((el) => {
        el.value = freshToken;
      });
    }
    return freshToken;
  } catch {
    return null;
  }
}

export function initContactPage(root, cleanups) {
  const contactEl = root.querySelector('.contact');
  if (!contactEl) return;

  const hmsEl = contactEl.querySelector('[data-studio-hms], [data-lisbon-hms]');
  const updateClock = () => {
    if (!hmsEl) return;
    const tz = hmsEl.dataset.tz || 'Asia/Kolkata';
    hmsEl.textContent = new Intl.DateTimeFormat('en-GB', {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      timeZone: tz,
    }).format(new Date());
  };
  updateClock();
  const clockInterval = window.setInterval(updateClock, 1000);
  cleanups.push(() => window.clearInterval(clockInterval));

  addResponsiveMotion(contactEl, cleanups, ({ reduce }, container) => {
    if (reduce) return;

    const titleSplit = splitText(container.querySelector('.contact__title'), 'lines,chars');
    const tl = gsap
      .timeline({ paused: true })
      .from(titleSplit.chars, {
        yPercent: 115,
        rotate: 5,
        stagger: 0.025,
        duration: 1.2,
        ease: EASE.out,
      })
      .from(
        '.contact__lead, .contact__info > *, .contact__pic',
        { y: 30, opacity: 0, stagger: 0.07, duration: 0.9 },
        0.3
      )
      .from('.contact__form > *', { y: 40, opacity: 0, stagger: 0.06, duration: 0.9 }, 0.4);

    waitForGate().then(() => tl.play());

    gsap.fromTo(
      '.contact__pic img',
      { yPercent: -6 },
      {
        yPercent: 6,
        ease: 'none',
        scrollTrigger: { trigger: '.contact__pic', start: 'top bottom', end: 'bottom top', scrub: true },
      }
    );
  });

  const rightCol = contactEl.querySelector('.contact__right');
  const form = contactEl.querySelector('[data-contact-form]');
  if (!rightCol || !form) return;

  const initialFormHtml = form.outerHTML;

  function bindForm(activeForm) {
    const nameInput = activeForm.querySelector('#c-name');
    const emailInput = activeForm.querySelector('#c-email');
    const phoneInput = activeForm.querySelector('#c-phone');
    const companyInput = activeForm.querySelector('#c-company');
    const websiteInput = activeForm.querySelector('#c-website');
    const messageInput = activeForm.querySelector('#c-msg');
    const summaryEl = activeForm.querySelector('#c-form-alert');
    const needBtns = [...activeForm.querySelectorAll('[data-need-value]')];
    const budgetBtns = [...activeForm.querySelectorAll('[data-budget-value]')];
    const timelineBtns = [...activeForm.querySelectorAll('[data-timeline-value]')];
    const submitBtn = activeForm.querySelector('button[type="submit"]');
    const rollSpans = [...(submitBtn?.querySelectorAll('.btn__roll > span') || [])];
    const icoWrap = submitBtn?.querySelector('.btn__ico');

    const getNeeds = () => needBtns.filter((b) => b.classList.contains('is-on')).map((b) => b.dataset.needValue);
    const getBudget = () => budgetBtns.find((b) => b.classList.contains('is-on'))?.dataset.budgetValue || '';
    const getTimeline = () => timelineBtns.find((b) => b.classList.contains('is-on'))?.dataset.timelineValue || '';

    const setSummary = (text) => {
      if (!summaryEl) return;
      if (text) {
        summaryEl.textContent = text;
        summaryEl.hidden = false;
      } else {
        summaryEl.textContent = '';
        summaryEl.hidden = true;
      }
    };

    const setFieldError = (fieldKey, message) => {
      const fieldTarget = activeForm.querySelector(`[data-field="${fieldKey}"]`);
      if (!fieldTarget) return;
      const wrapper = fieldTarget.closest('.field');
      let errEl = wrapper?.querySelector(`#err-${fieldKey}`);

      if (message) {
        fieldTarget.setAttribute('aria-invalid', 'true');
        fieldTarget.setAttribute('aria-describedby', `err-${fieldKey}`);
        if (!errEl && wrapper) {
          errEl = document.createElement('p');
          errEl.id = `err-${fieldKey}`;
          errEl.className = 'field__err';
          errEl.setAttribute('role', 'alert');
          wrapper.appendChild(errEl);
        }
        if (errEl) errEl.textContent = message;
      } else {
        fieldTarget.setAttribute('aria-invalid', 'false');
        fieldTarget.removeAttribute('aria-describedby');
        errEl?.remove();
      }
    };

    const clearFieldError = (fieldKey) => {
      setFieldError(fieldKey, '');
      setSummary('');
    };

    needBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const next = !btn.classList.contains('is-on');
        btn.classList.toggle('is-on', next);
        btn.setAttribute('aria-pressed', next ? 'true' : 'false');
        clearFieldError('needs');
      });
    });

    budgetBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const wasOn = btn.classList.contains('is-on');
        budgetBtns.forEach((other) => {
          const active = !wasOn && other === btn;
          other.classList.toggle('is-on', active);
          other.setAttribute('aria-checked', active ? 'true' : 'false');
        });
      });
    });

    timelineBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const wasOn = btn.classList.contains('is-on');
        timelineBtns.forEach((other) => {
          const active = !wasOn && other === btn;
          other.classList.toggle('is-on', active);
          other.setAttribute('aria-checked', active ? 'true' : 'false');
        });
      });
    });

    nameInput?.addEventListener('input', () => clearFieldError('name'));
    emailInput?.addEventListener('input', () => clearFieldError('email'));
    messageInput?.addEventListener('input', () => clearFieldError('message'));

    const postEnquiry = async (payload, csrfToken) =>
      fetch(activeForm.action, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(payload),
      });

    activeForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      setSummary('');

      const payload = {
        name: nameInput?.value || '',
        email: emailInput?.value || '',
        phone: phoneInput?.value || '',
        company: companyInput?.value || '',
        needs: getNeeds(),
        budget: getBudget(),
        timeline: getTimeline(),
        message: messageInput?.value || '',
        website_url: websiteInput?.value || '',
      };

      const errors = validateContact(payload);
      ['name', 'email', 'needs', 'message'].forEach((key) => setFieldError(key, errors[key] || ''));

      const invalidKeys = ['name', 'email', 'needs', 'message'].filter((key) => errors[key]);
      if (invalidKeys.length > 0) {
        const missingLabels = invalidKeys.map((k) => FIELD_LABELS[k] || k).join(', ');
        setSummary(`Please check required fields: ${missingLabels}.`);
        const firstEl = activeForm.querySelector(`[data-field="${invalidKeys[0]}"]`);
        if (firstEl) {
          scrollToTarget(firstEl, -140);
          window.setTimeout(() => firstEl.focus({ preventScroll: true }), 180);
        }
        return;
      }

      if (submitBtn) submitBtn.disabled = true;
      rollSpans.forEach((span) => {
        span.textContent = 'Sending…';
      });
      if (icoWrap) icoWrap.style.display = 'none';

      try {
        let csrf =
          activeForm.querySelector('input[name="_token"]')?.value ||
          document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
          '';

        let res = await postEnquiry(payload, csrf);

        // Transparently refresh stale session CSRF tokens (HTTP 419) and retry once
        if (res.status === 419) {
          const fresh = await refreshCsrfToken();
          if (fresh) {
            csrf = fresh;
            res = await postEnquiry(payload, csrf);
          }
        }

        const data = await res.json().catch(() => null);
        if (!res.ok) {
          if (res.status === 429) {
            setSummary('Too many requests in a short time. Please wait a minute and try again.');
          } else if (res.status === 419) {
            setSummary('Your session expired. Please reload the page and send your brief again.');
          } else if (data?.errors) {
            ['name', 'email', 'needs', 'message'].forEach((key) => {
              if (data.errors[key]?.[0]) setFieldError(key, data.errors[key][0]);
            });
            setSummary('Please review the highlighted fields above.');
          } else {
            setSummary(data?.message || 'Unable to send brief right now. Please try again.');
          }
          if (submitBtn) submitBtn.disabled = false;
          rollSpans.forEach((span) => {
            span.textContent = 'Send the brief';
          });
          if (icoWrap) icoWrap.style.display = '';
          return;
        }

        await new Promise((r) => setTimeout(r, 450));

        const firstName = data?.firstName || payload.name.trim().split(' ')[0];
        trackEvent('generate_lead', {
          service_count: payload.needs.length,
          budget_scope: payload.budget || 'unspecified',
        });

        const doneEl = document.createElement('div');
        doneEl.className = 'contact__done';
        doneEl.setAttribute('role', 'status');
        doneEl.innerHTML = `
          <span class="contact__tick">
            <svg class="ico" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
          </span>
          <h2></h2>
          <p></p>
          <button type="button" class="btn btn--ghost" data-send-another>
            <span class="btn__inner" data-mag-inner>
              <span class="btn__roll"><span>Send another brief</span><span aria-hidden="true">Send another brief</span></span>
              <span class="btn__ico">
                <svg class="ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
              </span>
            </span>
          </button>
        `;
        doneEl.querySelector('h2').textContent = `Thanks, ${firstName}.`;
        doneEl.querySelector('p').textContent =
          `Your project brief is saved. Our engineers will review your requirements and reply to ${payload.email} with next steps.`;

        rightCol.innerHTML = '';
        rightCol.appendChild(doneEl);
        scrollToTarget(rightCol, -120);

        gsap.from('.contact__done > *', {
          y: 30,
          opacity: 0,
          stagger: 0.1,
          duration: 0.9,
          ease: EASE.out,
        });

        doneEl.querySelector('[data-send-another]')?.addEventListener('click', () => {
          rightCol.innerHTML = initialFormHtml;
          const freshForm = rightCol.querySelector('[data-contact-form]');
          if (freshForm) {
            const msg = freshForm.querySelector('#c-msg');
            if (msg) msg.value = '';
            const tokenInput = freshForm.querySelector('input[name="_token"]');
            const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (tokenInput && metaToken) tokenInput.value = metaToken;
            bindForm(freshForm);
          }
        });
      } catch {
        setSummary('Network error while sending. Please check your connection and try again.');
        if (submitBtn) submitBtn.disabled = false;
        rollSpans.forEach((span) => {
          span.textContent = 'Send the brief';
        });
        if (icoWrap) icoWrap.style.display = '';
      }
    });
  }

  bindForm(form);
}
