(function () {
  'use strict';

  function bindDragScroll(el) {
    let down = false;
    let dragging = false;
    let startX = 0;
    let startLeft = 0;

    el.addEventListener('mousedown', (e) => {
      if (e.button !== 0) return;
      down = true;
      dragging = false;
      startX = e.pageX;
      startLeft = el.scrollLeft;
    });

    window.addEventListener('mousemove', (e) => {
      if (!down) return;
      const dx = e.pageX - startX;
      if (!dragging && Math.abs(dx) > 6) {
        dragging = true;
        el.classList.add('is-dragging');
      }
      // UBAH DI SINI: kecepatan geser drag horizontal (default 1.15)
      if (dragging) el.scrollLeft = startLeft - dx * 1.15;
    });

    window.addEventListener('mouseup', () => {
      if (!down) return;
      down = false;
      if (dragging) {
        window.setTimeout(() => {
          el.classList.remove('is-dragging');
          dragging = false;
        }, 40);
      }
    });
  }

  function initHeaderScroll() {
    const header = document.getElementById('siteHeader');
    if (!header) return;
    // UBAH DI SINI: jarak scroll (px) sebelum background navbar aktif
    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 18);
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  function initCategoryStrip() {
    const track = document.getElementById('categoryStripTrack');
    if (!track) return;
    const prev = document.getElementById('categoryStripPrev');
    const next = document.getElementById('categoryStripNext');
    const step = () => Math.max(240, Math.round(track.clientWidth * 0.55));

    const sync = () => {
      const max = Math.max(0, track.scrollWidth - track.clientWidth);
      if (prev) prev.disabled = track.scrollLeft <= 4;
      if (next) next.disabled = max <= 4 || track.scrollLeft >= max - 4;
    };

    prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));

    track.addEventListener('wheel', (e) => {
      if (Math.abs(e.deltaY) <= Math.abs(e.deltaX)) return;
      const max = track.scrollWidth - track.clientWidth;
      if (max <= 0) return;
      if ((e.deltaY > 0 && track.scrollLeft < max - 1) || (e.deltaY < 0 && track.scrollLeft > 0)) {
        e.preventDefault();
        track.scrollLeft += e.deltaY;
      }
    }, { passive: false });

    bindDragScroll(track);
    track.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync, { passive: true });
    sync();

    const pills = Array.from(document.querySelectorAll('.jump-pill[data-target-section]'));
    if (!pills.length || !('IntersectionObserver' in window)) return;

    const pillById = new Map();
    const sections = [];
    pills.forEach((pill) => {
      const id = pill.getAttribute('data-target-section');
      const sec = id ? document.getElementById(id) : null;
      if (sec) {
        pillById.set(id, pill);
        sections.push(sec);
      }
    });
    if (!sections.length) return;

    const observer = new IntersectionObserver((entries) => {
      const top = entries.filter((e) => e.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
      const active = top ? pillById.get(top.target.id) : null;
      if (!active) return;

      pills.forEach((p) => p.classList.remove('is-active'));
      active.classList.add('is-active');

      const left = active.offsetLeft;
      const right = left + active.offsetWidth;
      if (left < track.scrollLeft || right > track.scrollLeft + track.clientWidth) {
        track.scrollTo({ left: Math.max(0, left - track.clientWidth / 2 + active.offsetWidth / 2), behavior: 'smooth' });
      }
    }, { rootMargin: '-25% 0px -55% 0px', threshold: [0.1, 0.3, 0.6] });

    sections.forEach((sec) => observer.observe(sec));
  }

  function initCarousels() {
    document.querySelectorAll('[data-carousel]').forEach((wrapper) => {
      const id = wrapper.getAttribute('data-carousel');
      const track = wrapper.querySelector('.carousel-track');
      if (!id || !track) return;

      const prev = document.querySelector(`[data-carousel-prev="${id}"]`);
      const next = document.querySelector(`[data-carousel-next="${id}"]`);
      const barTrack = wrapper.querySelector('.carousel-progress');
      const bar = wrapper.querySelector('[data-carousel-progress]');

      const step = () => {
        const card = track.querySelector('.comp-card');
        if (!card) return 340;
        const styles = window.getComputedStyle(track);
        const gap = parseFloat(styles.columnGap || styles.gap || '20') || 20;
        return card.getBoundingClientRect().width + gap;
      };

      const sync = () => {
        const max = Math.max(0, track.scrollWidth - track.clientWidth);
        const cur = track.scrollLeft;
        if (prev) prev.disabled = cur <= 4;
        if (next) next.disabled = max <= 4 || cur >= max - 4;

        if (bar) {
          if (max <= 0) {
            bar.style.width = '100%';
            bar.style.transform = 'translateX(0%)';
          } else {
            const widthPct = Math.min(1, Math.max(0.18, track.clientWidth / track.scrollWidth)) * 100;
            const maxShift = ((100 - widthPct) / widthPct) * 100;
            bar.style.width = `${widthPct.toFixed(2)}%`;
            bar.style.transform = `translateX(${((cur / max) * maxShift).toFixed(2)}%)`;
          }
        }
      };

      prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
      next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
      track.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
          e.preventDefault();
          track.scrollBy({ left: e.key === 'ArrowRight' ? step() : -step(), behavior: 'smooth' });
        }
      });

      bindDragScroll(track);

      if (barTrack && bar) {
        let barDragging = false;
        let grabX = 0;

        const scrollToX = (clientX) => {
          const max = Math.max(0, track.scrollWidth - track.clientWidth);
          if (max <= 0) return;
          const rect = barTrack.getBoundingClientRect();
          const usable = Math.max(1, rect.width - bar.getBoundingClientRect().width);
          const left = Math.min(usable, Math.max(0, clientX - rect.left - grabX));
          track.scrollLeft = (left / usable) * max;
          sync();
        };

        barTrack.addEventListener('pointerdown', (e) => {
          if (e.button !== 0 && e.pointerType === 'mouse') return;
          if (track.scrollWidth <= track.clientWidth) return;
          e.preventDefault();
          const rect = bar.getBoundingClientRect();
          const hitThumb = e.clientX >= rect.left && e.clientX <= rect.right;
          grabX = hitThumb ? e.clientX - rect.left : rect.width / 2;
          barDragging = true;
          barTrack.classList.add('is-dragging');
          track.classList.add('is-dragging');
          barTrack.setPointerCapture?.(e.pointerId);
          if (!hitThumb) scrollToX(e.clientX);
        });

        barTrack.addEventListener('pointermove', (e) => {
          if (barDragging) scrollToX(e.clientX);
        });

        const stopDrag = (e) => {
          if (!barDragging) return;
          barDragging = false;
          barTrack.classList.remove('is-dragging');
          track.classList.remove('is-dragging');
          try { barTrack.releasePointerCapture?.(e.pointerId); } catch (_) {}
        };

        barTrack.addEventListener('pointerup', stopDrag);
        barTrack.addEventListener('pointercancel', stopDrag);
      }

      track.addEventListener('scroll', sync, { passive: true });
      window.addEventListener('resize', sync, { passive: true });
      sync();
    });
  }

  function initHeroSearch() {
    const shell = document.getElementById('heroSearchShell');
    const input = document.getElementById('searchKeyword');
    const panel = document.getElementById('searchSuggestions');
    const list = document.getElementById('searchSuggestionList');
    const count = document.getElementById('searchMatchCount');
    if (!shell || !input || !panel || !list || !count) return;

    const seen = new Set();
    const catalog = [];
    document.querySelectorAll('.comp-card').forEach((card) => {
      const href = card.getAttribute('href') || '#';
      if (seen.has(href)) return;
      seen.add(href);
      const categoryName = card.querySelector('.comp-badge--category')?.textContent.trim() || '';
      catalog.push({
        href,
        title: card.querySelector('.comp-card__title')?.textContent.trim() || '',
        organizer: card.querySelector('.comp-card__organizer span')?.textContent.trim() || '',
        categoryName,
        format: card.querySelector('.comp-badge--format')?.textContent.trim() || '',
        index: `${card.getAttribute('data-comp-title') || ''} ${card.getAttribute('data-comp-org') || ''} ${categoryName.toLowerCase()}`,
      });
    });

    const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const close = () => panel.classList.remove('is-visible');

    const render = () => {
      const q = input.value.trim().toLowerCase();
      if (!q) return close();

      const matches = catalog.filter((item) => item.index.includes(q));
      count.textContent = `${matches.length} ${matches.length === 1 ? 'match' : 'matches'}`;

      // UBAH DI SINI: teks saat pencarian kosong & batas jumlah hasil preview (default 6)
      list.innerHTML = !matches.length
        ? '<div class="search-suggestions__empty">No matching competitions found.</div>'
        : matches.slice(0, 6).map((item) => `
          <a href="${esc(item.href)}" class="search-suggestion-item">
            <div>
              <div class="search-suggestion-item__title">${esc(item.title)}</div>
              <div class="search-suggestion-item__meta">${esc(item.categoryName)}${item.organizer ? ' &middot; ' + esc(item.organizer) : ''}</div>
            </div>
            ${item.format ? `<span class="search-suggestion-item__badge">${esc(item.format)}</span>` : ''}
          </a>`).join('');

      panel.classList.add('is-visible');
    };

    input.addEventListener('input', render);
    input.addEventListener('focus', render);
    document.addEventListener('click', (e) => { if (!shell.contains(e.target)) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  }

  function initPosterLightbox() {
    const trigger = document.getElementById('detailPosterTrigger');
    const box = document.getElementById('posterLightbox');
    if (!trigger || !box) return;

    const setOpen = (open) => {
      box.classList.toggle('is-open', open);
      box.setAttribute('aria-hidden', String(!open));
      document.body.style.overflow = open ? 'hidden' : '';
    };

    trigger.addEventListener('click', () => setOpen(true));
    trigger.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        setOpen(true);
      }
    });
    box.querySelectorAll('[data-lightbox-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && box.classList.contains('is-open')) setOpen(false);
    });
  }

  function initSortControl() {
    const select = document.getElementById('catalogSortSelect');
    select?.addEventListener('change', () => {
      const url = new URL(window.location.href);
      url.searchParams.set('sort', select.value);
      window.location.href = url.toString();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    window.lucide?.createIcons?.();
    initHeaderScroll();
    initCategoryStrip();
    initCarousels();
    initHeroSearch();
    initPosterLightbox();
    initSortControl();
  });
})();
