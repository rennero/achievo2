(function () {
  'use strict';

  function initLiveCatalogFilter() {
    const search = document.getElementById('adminCatalogSearch');
    const category = document.getElementById('adminCatalogCategory');
    const reset = document.getElementById('adminCatalogReset');
    const grid = document.getElementById('adminCatalogGrid');
    if (!search || !category || !grid) return;

    const cards = Array.from(grid.querySelectorAll('.admin-comp-card'));
    const apply = () => {
      const q = search.value.trim().toLowerCase();
      const cat = category.value;
      cards.forEach((card) => {
        const title = (card.getAttribute('data-comp-name') || '').toLowerCase();
        const cardCat = card.getAttribute('data-comp-category') || '';
        card.classList.toggle('is-hidden', !((q === '' || title.includes(q)) && (cat === '' || cardCat === cat)));
      });
      if (reset) reset.style.display = (q !== '' || cat !== '') ? 'inline-flex' : 'none';
    };

    search.addEventListener('input', apply);
    category.addEventListener('change', apply);
    reset?.addEventListener('click', (e) => {
      e.preventDefault();
      search.value = '';
      category.value = '';
      apply();
      search.focus();
    });
    apply();
  }

  function initDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    const idInput = document.getElementById('deleteConfirmId');
    const nameEl = document.getElementById('deleteConfirmName');
    if (!modal || !idInput || !nameEl) return;

    const toggle = (open) => {
      modal.classList.toggle('is-open', open);
      modal.setAttribute('aria-hidden', String(!open));
      document.body.style.overflow = open ? 'hidden' : '';
    };

    document.querySelectorAll('[data-open-delete-modal]').forEach((btn) => {
      btn.addEventListener('click', () => {
        idInput.value = btn.getAttribute('data-comp-id') || '';
        nameEl.textContent = btn.getAttribute('data-comp-name') || 'this competition';
        toggle(true);
      });
    });

    modal.querySelectorAll('[data-close-delete-modal]').forEach((el) => el.addEventListener('click', () => toggle(false)));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) toggle(false);
    });
  }

  function initPosterUploadPreview() {
    document.querySelectorAll('[data-poster-input]').forEach((input) => {
      const preview = document.getElementById(input.getAttribute('data-poster-input') || '');
      const placeholder = document.getElementById(input.getAttribute('data-poster-placeholder') || '');
      const dropzone = input.closest('.poster-dropzone');
      const fileLabel = dropzone?.querySelector('[data-poster-filename]');

      input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file || !file.type.startsWith('image/')) return;
        if (fileLabel) fileLabel.textContent = `${file.name} (${Math.max(1, Math.round(file.size / 1024))} KB)`;
        if (preview) {
          const reader = new FileReader();
          reader.onload = (e) => {
            if (typeof e.target?.result === 'string') {
              preview.src = e.target.result;
              preview.classList.remove('is-empty');
              if (placeholder) placeholder.style.display = 'none';
            }
          };
          reader.readAsDataURL(file);
        }
      });

      if (dropzone) {
        ['dragenter', 'dragover'].forEach((ev) => dropzone.addEventListener(ev, () => dropzone.classList.add('is-dragover')));
        ['dragleave', 'drop'].forEach((ev) => dropzone.addEventListener(ev, () => dropzone.classList.remove('is-dragover')));
      }
    });
  }

  function initRegistrationFeeToggle() {
    const toggle = document.querySelector('[data-fee-free-toggle]');
    const amount = document.querySelector('[data-fee-amount]');
    if (!toggle || !amount) return;

    const sync = () => {
      amount.disabled = toggle.checked;
      if (toggle.checked) amount.value = '';
    };
    toggle.addEventListener('change', sync);
    sync();
  }

  document.addEventListener('DOMContentLoaded', () => {
    window.lucide?.createIcons?.();
    initLiveCatalogFilter();
    initDeleteModal();
    initPosterUploadPreview();
    initRegistrationFeeToggle();
  });
})();
