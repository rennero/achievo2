(function () {
  'use strict';

  function initIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  function initHeaderScroll() {
    const header = document.getElementById('siteHeader');
    if (!header) return;

    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 18);
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  function initCategoryStripScroll() {
    const track = document.getElementById('categoryStripTrack');
    const prevBtn = document.getElementById('categoryStripPrev');
    const nextBtn = document.getElementById('categoryStripNext');
    if (!track) return;

    const getStep = () => Math.max(240, Math.round(track.clientWidth * 0.55));
    const updateButtons = () => {
      const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
      if (prevBtn) prevBtn.disabled = track.scrollLeft <= 4;
      if (nextBtn) nextBtn.disabled = maxScroll <= 4 || track.scrollLeft >= maxScroll - 4;
    };

    if (prevBtn) prevBtn.addEventListener('click', () => track.scrollBy({ left: -getStep(), behavior: 'smooth' }));
    if (nextBtn) nextBtn.addEventListener('click', () => track.scrollBy({ left: getStep(), behavior: 'smooth' }));

    track.addEventListener('wheel', (event) => {
      if (Math.abs(event.deltaY) <= Math.abs(event.deltaX)) return;
      const maxScroll = track.scrollWidth - track.clientWidth;
      if (maxScroll <= 0) return;

      const scrollingRight = event.deltaY > 0;
      if ((scrollingRight && track.scrollLeft < maxScroll - 1) || (!scrollingRight && track.scrollLeft > 0)) {
        event.preventDefault();
        track.scrollLeft += event.deltaY;
      }
    }, { passive: false });

    let isDown = false;
    let isDragging = false;
    let startX = 0;
    let startScrollLeft = 0;

    track.addEventListener('mousedown', (event) => {
      if (event.button !== 0) return;
      isDown = true;
      isDragging = false;
      startX = event.pageX;
      startScrollLeft = track.scrollLeft;
    });

    window.addEventListener('mousemove', (event) => {
      if (!isDown) return;
      const deltaX = event.pageX - startX;
      if (!isDragging && Math.abs(deltaX) > 6) {
        isDragging = true;
        track.classList.add('is-dragging');
      }
      if (isDragging) track.scrollLeft = startScrollLeft - deltaX * 1.15;
    });

    window.addEventListener('mouseup', () => {
      if (!isDown) return;
      isDown = false;
      if (isDragging) {
        window.setTimeout(() => {
          track.classList.remove('is-dragging');
          isDragging = false;
        }, 40);
      }
    });

    track.addEventListener('scroll', updateButtons, { passive: true });
    window.addEventListener('resize', updateButtons, { passive: true });
    updateButtons();
  }

  function initCategoryJumpSpy() {
    const track = document.getElementById('categoryStripTrack');
    const pills = Array.from(document.querySelectorAll('.jump-pill[data-target-section]'));
    if (!pills.length || !('IntersectionObserver' in window)) return;

    const pillBySection = new Map();
    const sections = [];

    pills.forEach((pill) => {
      const id = pill.getAttribute('data-target-section');
      const section = id ? document.getElementById(id) : null;
      if (section) {
        pillBySection.set(id, pill);
        sections.push(section);
      }
    });

    if (!sections.length) return;

    const setActive = (id) => {
      pills.forEach((p) => p.classList.remove('is-active'));
      const activePill = pillBySection.get(id);
      if (!activePill) return;

      activePill.classList.add('is-active');
      if (track) {
        const left = activePill.offsetLeft;
        const right = left + activePill.offsetWidth;
        if (left < track.scrollLeft || right > track.scrollLeft + track.clientWidth) {
          track.scrollTo({
            left: Math.max(0, left - track.clientWidth / 2 + activePill.offsetWidth / 2),
            behavior: 'smooth',
          });
        }
      }
    };

    const observer = new IntersectionObserver(
      (entries) => {
        const visible = entries
          .filter((entry) => entry.isIntersecting)
          .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
        if (visible.length > 0) setActive(visible[0].target.id);
      },
      { rootMargin: '-25% 0px -55% 0px', threshold: [0.1, 0.3, 0.6] }
    );

    sections.forEach((section) => observer.observe(section));
  }

  function initPosterLightbox() {
    const trigger = document.getElementById('detailPosterTrigger');
    const lightbox = document.getElementById('posterLightbox');
    if (!trigger || !lightbox) return;

    const setOpen = (isOpen) => {
      lightbox.classList.toggle('is-open', isOpen);
      lightbox.setAttribute('aria-hidden', String(!isOpen));
      document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    trigger.addEventListener('click', () => setOpen(true));
    trigger.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        setOpen(true);
      }
    });

    lightbox.querySelectorAll('[data-lightbox-close]').forEach((el) => {
      el.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && lightbox.classList.contains('is-open')) setOpen(false);
    });
  }

  function initSortControl() {
    const sortSelect = document.getElementById('catalogSortSelect');
    if (!sortSelect) return;

    sortSelect.addEventListener('change', () => {
      const url = new URL(window.location.href);
      url.searchParams.set('sort', sortSelect.value);
      window.location.href = url.toString();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initIcons();
    initHeaderScroll();
    initCategoryStripScroll();
    initCategoryJumpSpy();
    initPosterLightbox();
    initSortControl();
  });
})();
