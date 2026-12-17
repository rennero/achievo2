(function () {
  'use strict';

  function setupCarousel(wrapper) {
    const id = wrapper.getAttribute('data-carousel');
    const track = wrapper.querySelector('.carousel-track');
    const progressTrack = wrapper.querySelector('.carousel-progress');
    const progressBar = wrapper.querySelector('[data-carousel-progress]');
    if (!id || !track) return;

    const prevBtn = document.querySelector(`[data-carousel-prev="${id}"]`);
    const nextBtn = document.querySelector(`[data-carousel-next="${id}"]`);

    const getStep = () => {
      const firstCard = track.querySelector('.comp-card');
      if (!firstCard) return 340;
      const styles = window.getComputedStyle(track);
      const gap = parseFloat(styles.columnGap || styles.gap || '20') || 20;
      return firstCard.getBoundingClientRect().width + gap;
    };

    const updateUI = () => {
      const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
      const current = track.scrollLeft;

      if (prevBtn) {
        prevBtn.disabled = current <= 4;
      }
      if (nextBtn) {
        nextBtn.disabled = maxScroll <= 4 || current >= maxScroll - 4;
      }

      if (progressBar) {
        if (maxScroll <= 0) {
          progressBar.style.width = '100%';
          progressBar.style.transform = 'translateX(0%)';
        } else {
          const visibleRatio = Math.min(1, Math.max(0.18, track.clientWidth / track.scrollWidth));
          const progress = current / maxScroll;
          const barWidthPercent = visibleRatio * 100;
          const maxShiftPercent = (100 - barWidthPercent) / barWidthPercent * 100;
          progressBar.style.width = `${barWidthPercent.toFixed(2)}%`;
          progressBar.style.transform = `translateX(${(progress * maxShiftPercent).toFixed(2)}%)`;
        }
      }
    };

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        track.scrollBy({ left: -getStep(), behavior: 'smooth' });
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        track.scrollBy({ left: getStep(), behavior: 'smooth' });
      });
    }

    track.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowRight') {
        event.preventDefault();
        track.scrollBy({ left: getStep(), behavior: 'smooth' });
      } else if (event.key === 'ArrowLeft') {
        event.preventDefault();
        track.scrollBy({ left: -getStep(), behavior: 'smooth' });
      }
    });

    let isPointerDown = false;
    let isDragging = false;
    let startX = 0;
    let startScrollLeft = 0;

    track.addEventListener('mousedown', (event) => {
      if (event.button !== 0) return;
      isPointerDown = true;
      isDragging = false;
      startX = event.pageX;
      startScrollLeft = track.scrollLeft;
    });

    window.addEventListener('mousemove', (event) => {
      if (!isPointerDown) return;
      const deltaX = event.pageX - startX;
      if (!isDragging && Math.abs(deltaX) > 6) {
        isDragging = true;
        track.classList.add('is-dragging');
      }
      if (isDragging) {
        track.scrollLeft = startScrollLeft - deltaX * 1.15;
      }
    });

    window.addEventListener('mouseup', () => {
      if (!isPointerDown) return;
      isPointerDown = false;
      if (isDragging) {
        window.setTimeout(() => {
          track.classList.remove('is-dragging');
          isDragging = false;
        }, 40);
      }
    });

    if (progressTrack && progressBar) {
      let isBarDragging = false;
      let grabOffsetX = 0;

      const scrollFromClientX = (clientX) => {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        if (maxScroll <= 0) return;

        const trackRect = progressTrack.getBoundingClientRect();
        const barWidth = progressBar.getBoundingClientRect().width;
        const usableWidth = Math.max(1, trackRect.width - barWidth);
        const thumbLeft = Math.min(usableWidth, Math.max(0, clientX - trackRect.left - grabOffsetX));
        const ratio = thumbLeft / usableWidth;

        track.scrollLeft = ratio * maxScroll;
        updateUI();
      };

      progressTrack.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 && event.pointerType === 'mouse') return;
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        if (maxScroll <= 0) return;

        event.preventDefault();
        const barRect = progressBar.getBoundingClientRect();
        const clickedThumb = event.clientX >= barRect.left && event.clientX <= barRect.right;

        grabOffsetX = clickedThumb ? event.clientX - barRect.left : barRect.width / 2;
        isBarDragging = true;
        progressTrack.classList.add('is-dragging');
        track.classList.add('is-dragging');

        if (progressTrack.setPointerCapture) {
          progressTrack.setPointerCapture(event.pointerId);
        }

        if (!clickedThumb) {
          scrollFromClientX(event.clientX);
        }
      });

      progressTrack.addEventListener('pointermove', (event) => {
        if (!isBarDragging) return;
        scrollFromClientX(event.clientX);
      });

      const stopBarDrag = (event) => {
        if (!isBarDragging) return;
        isBarDragging = false;
        progressTrack.classList.remove('is-dragging');
        track.classList.remove('is-dragging');
        if (progressTrack.releasePointerCapture && event && event.pointerId !== undefined) {
          try {
            progressTrack.releasePointerCapture(event.pointerId);
          } catch (err) {

          }
        }
      };

      progressTrack.addEventListener('pointerup', stopBarDrag);
      progressTrack.addEventListener('pointercancel', stopBarDrag);
    }

    track.addEventListener('scroll', updateUI, { passive: true });
    window.addEventListener('resize', updateUI, { passive: true });
    updateUI();
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-carousel]').forEach(setupCarousel);
  });
})();
