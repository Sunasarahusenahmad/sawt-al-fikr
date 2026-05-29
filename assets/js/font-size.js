/**
 * Font Size Controls — Sawt Al Fikr
 */
(function () {
  'use strict';

  const FONT_KEY = 'sef-font-size';
  const MIN = 14, MAX = 24, STEP = 2, DEFAULT = 16;

  function getSize() { return parseInt(localStorage.getItem(FONT_KEY) || DEFAULT, 10); }
  function setSize(size) {
    size = Math.min(MAX, Math.max(MIN, size));
    document.documentElement.style.setProperty('--font-size-base', size + 'px');
    document.body.style.fontSize = size + 'px';
    localStorage.setItem(FONT_KEY, size);
  }

  // Apply saved size on load
  setSize(getSize());

  document.addEventListener('click', function (e) {
    if (e.target.closest('.js-font-decrease')) setSize(getSize() - STEP);
    if (e.target.closest('.js-font-reset'))    setSize(DEFAULT);
    if (e.target.closest('.js-font-increase')) setSize(getSize() + STEP);
  });
})();
