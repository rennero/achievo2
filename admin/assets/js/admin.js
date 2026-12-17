(function () {
  'use strict';

  function initIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  function initLiveCatalogFilter() {
    const searchInput = document.getElementById('adminCatalogSearch');
    const categorySelect = document.getElementById('adminCatalogCategory');
    const resetBtn = document.getElementById('adminCatalogReset');
    const grid = document.getElementById('adminCatalogGrid');
    if (!searchInput || !categorySelect || !grid) return;

    const cards = Array.from(grid.querySelectorAll('.admin-comp-card'));

    const applyFilter = () => {
      const q = searchInput.value.trim().toLowerCase();
      const cat = categorySelect.value;

      cards.forEach((card) => {
        const title = (card.getAttribute('data-comp-name') || '').toLowerCase();
        const cardCat = card.getAttribute('data-comp-category') || '';
        const show = (q === '' || title.includes(q)) && (cat === '' || cardCat === cat);
        card.classList.toggle('is-hidden', !show);
      });

      if (resetBtn) {
        resetBtn.style.display = q !== '' || cat !== '' ? 'inline-flex' : 'none';
      }
    };

    searchInput.addEventListener('input', applyFilter);
    categorySelect.addEventListener('change', applyFilter);

    if (resetBtn) {
      resetBtn.addEventListener('click', (event) => {
        event.preventDefault();
        searchInput.value = '';
        categorySelect.value = '';
        applyFilter();
        searchInput.focus();
      });
    }

    applyFilter();
  }

  function initDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    const idInput = document.getElementById('deleteConfirmId');
    const nameEl = document.getElementById('deleteConfirmName');
    if (!modal || !idInput || !nameEl) return;

    const closeModal = () => {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    const openModal = (id, name) => {
      idInput.value = id;
      nameEl.textContent = name;
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    document.querySelectorAll('[data-open-delete-modal]').forEach((btn) => {
      btn.addEventListener('click', () => {
        openModal(btn.getAttribute('data-comp-id') || '', btn.getAttribute('data-comp-name') || 'this competition');
      });
    });

    modal.querySelectorAll('[data-close-delete-modal]').forEach((el) => {
      el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
  }

  function initPosterUploadPreview() {
    document.querySelectorAll('[data-poster-input]').forEach((input) => {
      const previewImg = document.getElementById(input.getAttribute('data-poster-input') || '');
      const placeholder = document.getElementById(input.getAttribute('data-poster-placeholder') || '');
      const dropzone = input.closest('.poster-dropzone');
      const fileLabel = dropzone?.querySelector('[data-poster-filename]');

      input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file || !file.type.startsWith('image/')) return;

        if (fileLabel) {
          fileLabel.textContent = `${file.name} (${Math.max(1, Math.round(file.size / 1024))} KB)`;
        }
        if (previewImg) {
          const reader = new FileReader();
          reader.onload = (e) => {
            if (typeof e.target?.result === 'string') {
              previewImg.src = e.target.result;
              previewImg.classList.remove('is-empty');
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
    const freeCheckbox = document.querySelector('[data-fee-free-toggle]');
    const amountInput = document.querySelector('[data-fee-amount]');
    if (!freeCheckbox || !amountInput) return;

    const sync = () => {
      amountInput.disabled = freeCheckbox.checked;
      if (freeCheckbox.checked) amountInput.value = '';
    };

    freeCheckbox.addEventListener('change', sync);
    sync();
  }

  document.addEventListener('DOMContentLoaded', () => {
    initIcons();
    initLiveCatalogFilter();
    initDeleteModal();
    initPosterUploadPreview();
    initRegistrationFeeToggle();
  });
})();
