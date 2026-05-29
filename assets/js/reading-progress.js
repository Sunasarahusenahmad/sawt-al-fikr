/**
 * Reading Progress Bar — Sawt Al Fikr
 */
(function () {
  'use strict';

  const bar = document.getElementById('reading-progress-bar');
  if (!bar) return;

  const article = document.querySelector('.entry-content') || document.querySelector('.single-article');
  if (!article) return;

  document.getElementById('reading-progress')?.removeAttribute('hidden');

  let ticking = false;

  function updateProgress() {
    const articleTop    = article.getBoundingClientRect().top + window.scrollY;
    const articleHeight = article.offsetHeight;
    const windowHeight  = window.innerHeight;
    const scrolled      = window.scrollY + windowHeight - articleTop;
    const progress      = Math.min(100, Math.max(0, (scrolled / articleHeight) * 100));
    bar.style.width = progress + '%';
    bar.parentElement.setAttribute('aria-valuenow', Math.round(progress));
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) { requestAnimationFrame(updateProgress); ticking = true; }
  }, { passive: true });

  updateProgress();
})();
