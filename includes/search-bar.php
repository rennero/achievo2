<?php
declare(strict_types=1);
?>
<div class="search-shell" id="heroSearchShell">
  <form
    action="<?= e(url('search.php')) ?>"
    method="GET"
    class="search-bar"
    id="heroSearchForm"
    role="search"
    autocomplete="off"
  >
    <span class="search-bar__icon" aria-hidden="true">
      <i data-lucide="search"></i>
    </span>
    <input
      type="search"
      id="searchKeyword"
      name="q"
      class="search-bar__input"
      placeholder="Search competitions..."
      aria-label="Search competitions"
      spellcheck="false"
    >
    <button type="submit" class="search-submit" aria-label="Search">
      <span>Search</span>
    </button>
  </form>

  <div class="search-suggestions" id="searchSuggestions" role="region" aria-live="polite" aria-label="Live search preview">
    <div class="search-suggestions__header">
      <span class="pixel-label">INSTANT PREVIEW</span>
      <span id="searchMatchCount">0 matches</span>
    </div>
    <div id="searchSuggestionList"></div>
  </div>
</div>
