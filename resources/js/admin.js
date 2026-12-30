import { initMagneticButtons } from './components/reveal';

initMagneticButtons(document.body);

// Toast dismissal
document.querySelectorAll('[data-toast-close]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const toast = btn.closest('[data-toast]');
    if (!toast) return;
    toast.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(-8px)';
    window.setTimeout(() => toast.remove(), 250);
  });
});

// Mobile admin drawer toggle
const burger = document.querySelector('[data-adm-burger]');
const mobileNav = document.querySelector('[data-adm-mobile-nav]');
if (burger && mobileNav) {
  burger.addEventListener('click', () => {
    const open = mobileNav.classList.toggle('is-open');
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
}

// Live Srinagar IST clock in admin footer/header if present
const clockEl = document.querySelector('[data-adm-clock]');
if (clockEl) {
  const tick = () => {
    clockEl.textContent = new Intl.DateTimeFormat('en-GB', {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      timeZone: clockEl.dataset.tz || 'Asia/Kolkata',
    }).format(new Date());
  };
  tick();
  window.setInterval(tick, 1000);
}

// Auto-generate clean slug on create forms until manually edited
document.querySelectorAll('[data-slug-source]').forEach((sourceInput) => {
  const targetSelector = sourceInput.dataset.slugSource;
  const slugInput = document.querySelector(targetSelector);
  if (!slugInput || slugInput.dataset.slugLocked === '1') return;

  slugInput.addEventListener('input', () => {
    slugInput.dataset.slugLocked = slugInput.value.trim() ? '1' : '';
  });

  sourceInput.addEventListener('input', () => {
    if (slugInput.dataset.slugLocked === '1') return;
    slugInput.value = sourceInput.value
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
  });
});

// Live image upload & picker preview
document.querySelectorAll('[data-img-field]').forEach((wrapper) => {
  const selectEl = wrapper.querySelector('[data-img-select]');
  const fileEl = wrapper.querySelector('[data-img-file]');
  const previewImg = wrapper.querySelector('[data-img-preview]');
  const baseUrl = wrapper.dataset.imgBase || '/assets/images/';

  if (selectEl && previewImg) {
    selectEl.addEventListener('change', () => {
      if (selectEl.value) {
        previewImg.src = baseUrl + selectEl.value.replace(/^\/+/, '');
      }
    });
  }

  if (fileEl && previewImg) {
    fileEl.addEventListener('change', () => {
      const file = fileEl.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        if (typeof ev.target?.result === 'string') {
          previewImg.src = ev.target.result;
        }
      };
      reader.readAsDataURL(file);
    });
  }
});

// Bespoke confirmation modal for destructive CMS actions
const confirmDialog = document.querySelector('#adm-confirm-dialog');
if (confirmDialog) {
  const titleEl = confirmDialog.querySelector('[data-confirm-title]');
  const bodyEl = confirmDialog.querySelector('[data-confirm-body]');
  const cancelBtn = confirmDialog.querySelector('[data-confirm-cancel]');
  const okBtn = confirmDialog.querySelector('[data-confirm-ok]');
  let pendingForm = null;

  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (form.dataset.confirmed === '1') return;
      event.preventDefault();
      pendingForm = form;
      if (titleEl) titleEl.textContent = form.dataset.confirmTitle || 'Confirm removal';
      if (bodyEl) bodyEl.textContent = form.dataset.confirm || 'This item will be removed from the database.';
      confirmDialog.showModal();
    });
  });

  cancelBtn?.addEventListener('click', () => {
    pendingForm = null;
    confirmDialog.close();
  });

  okBtn?.addEventListener('click', () => {
    if (!pendingForm) return;
    const form = pendingForm;
    pendingForm = null;
    confirmDialog.close();
    form.dataset.confirmed = '1';
    form.submit();
  });
}
