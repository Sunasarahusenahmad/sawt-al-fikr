/**
 * AJAX Live Search — Sawt Al Fikr
 */
(function () {
  'use strict';

  const input    = document.getElementById('header-search-input');
  const dropdown = document.getElementById('search-results-dropdown');
  if (!input || !dropdown) return;

  let debounceTimer = null;
  let lastQuery = '';
  let currentRequest = null;

  const strings = (typeof SEF !== 'undefined' && SEF.strings) ? SEF.strings : { searching: 'تلاش ہو رہی ہے...', noResults: 'کوئی نتیجہ نہیں ملا' };
  const ajaxUrl = typeof SEF !== 'undefined' ? SEF.ajaxUrl : '/wp-admin/admin-ajax.php';
  const nonce   = typeof SEF !== 'undefined' ? SEF.nonce : '';

  function showDropdown() {
    dropdown.removeAttribute('hidden');
    input.setAttribute('aria-expanded', 'true');
  }

  function hideDropdown() {
    dropdown.setAttribute('hidden', '');
    input.setAttribute('aria-expanded', 'false');
    dropdown.innerHTML = '';
  }

  function renderResults(results) {
    if (!results || results.length === 0) {
      dropdown.innerHTML = '<div class="search-no-results">' + strings.noResults + '</div>';
      showDropdown();
      return;
    }

    const ul = document.createElement('ul');
    ul.className = 'search-results-list';
    ul.setAttribute('role', 'listbox');

    results.forEach(function (r) {
      const li = document.createElement('li');
      li.className = 'search-result-item';
      li.setAttribute('role', 'option');
      li.innerHTML =
        '<a href="' + r.url + '" class="search-result-link">' +
          (r.thumbnail ? '<img src="' + r.thumbnail + '" alt="" width="60" height="45" loading="lazy" class="search-result-thumb">' : '') +
          '<div class="search-result-info">' +
            '<span class="search-result-type badge badge--muted">' + (r.type || '') + '</span>' +
            '<strong class="search-result-title">' + r.title + '</strong>' +
            '<span class="search-result-date">' + (r.date || '') + '</span>' +
          '</div>' +
        '</a>';
      ul.appendChild(li);
    });

    dropdown.innerHTML = '';
    dropdown.appendChild(ul);
    showDropdown();
  }

  function doSearch(query) {
    if (query === lastQuery) return;
    lastQuery = query;

    if (query.length < 3) { hideDropdown(); return; }

    dropdown.innerHTML = '<div class="search-loading"><span class="spinner"></span> ' + strings.searching + '</div>';
    showDropdown();

    if (currentRequest) currentRequest.abort?.();

    const data = new FormData();
    data.append('action', 'sef_live_search');
    data.append('nonce', nonce);
    data.append('query', query);

    const controller = new AbortController();
    currentRequest = controller;

    fetch(ajaxUrl, { method: 'POST', body: data, signal: controller.signal })
      .then((r) => r.json())
      .then((res) => {
        currentRequest = null;
        if (res.success) renderResults(res.data);
        else dropdown.innerHTML = '<div class="search-no-results">' + strings.noResults + '</div>';
      })
      .catch((err) => {
        if (err.name !== 'AbortError') {
          dropdown.innerHTML = '<div class="search-no-results">' + strings.noResults + '</div>';
        }
      });
  }

  input.addEventListener('input', function () {
    const query = this.value.trim();
    clearTimeout(debounceTimer);
    if (query.length < 3) { hideDropdown(); lastQuery = ''; return; }
    debounceTimer = setTimeout(() => doSearch(query), 300);
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { hideDropdown(); this.blur(); }
  });

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.header-search')) hideDropdown();
  });
})();
