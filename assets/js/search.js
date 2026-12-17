(function () {
  'use strict';

  function initHeroSearch() {
    const shell = document.getElementById('heroSearchShell');
    const keywordInput = document.getElementById('searchKeyword');
    const panel = document.getElementById('searchSuggestions');
    const listEl = document.getElementById('searchSuggestionList');
    const countEl = document.getElementById('searchMatchCount');

    if (!shell || !keywordInput || !panel || !listEl || !countEl) return;

    const seen = new Set();
    const catalog = [];

    document.querySelectorAll('.comp-card').forEach((card) => {
      const href = card.getAttribute('href') || '#';
      if (seen.has(href)) return;
      seen.add(href);

      const title = card.querySelector('.comp-card__title')?.textContent.trim() || '';
      const organizer = card.querySelector('.comp-card__organizer span')?.textContent.trim() || '';
      const categoryName = card.querySelector('.comp-badge--category')?.textContent.trim() || '';
      const format = card.querySelector('.comp-badge--format')?.textContent.trim() || '';

      catalog.push({
        href,
        title,
        organizer,
        categoryName,
        format,
        searchIndex: `${card.getAttribute('data-comp-title') || ''} ${card.getAttribute('data-comp-org') || ''} ${categoryName.toLowerCase()}`,
      });
    });

    const escapeHtml = (str) =>
      str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    const closePanel = () => panel.classList.remove('is-visible');

    const renderMatches = () => {
      const q = keywordInput.value.trim().toLowerCase();
      if (!q) {
        closePanel();
        return;
      }

      const matches = catalog.filter((item) => item.searchIndex.includes(q));
      countEl.textContent = `${matches.length} ${matches.length === 1 ? 'match' : 'matches'}`;

      if (!matches.length) {
        listEl.innerHTML = '<div class="search-suggestions__empty">No matching competitions found.</div>';
      } else {
        listEl.innerHTML = matches.slice(0, 6).map((item) => `
          <a href="${escapeHtml(item.href)}" class="search-suggestion-item">
            <div>
              <div class="search-suggestion-item__title">${escapeHtml(item.title)}</div>
              <div class="search-suggestion-item__meta">${escapeHtml(item.categoryName)}${item.organizer ? ' &middot; ' + escapeHtml(item.organizer) : ''}</div>
            </div>
            ${item.format ? `<span class="search-suggestion-item__badge">${escapeHtml(item.format)}</span>` : ''}
          </a>`).join('');
      }

      panel.classList.add('is-visible');
    };

    keywordInput.addEventListener('input', renderMatches);
    keywordInput.addEventListener('focus', renderMatches);

    document.addEventListener('click', (event) => {
      if (!shell.contains(event.target)) closePanel();
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closePanel();
    });
  }

  document.addEventListener('DOMContentLoaded', initHeroSearch);
})();
