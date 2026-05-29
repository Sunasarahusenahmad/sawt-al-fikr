/**
 * Hero Slider — Sawt Al Fikr
 * Vanilla JS, no dependencies. Touch + keyboard + auto-play.
 */
(function () {
  'use strict';

  const slider = document.querySelector('.hero-slider');
  if (!slider) return;

  const track   = slider.querySelector('.slider-track');
  const slides  = slider.querySelectorAll('.slide');
  const dots    = slider.querySelectorAll('.slider-dot');
  const prevBtn = slider.querySelector('.slider-prev');
  const nextBtn = slider.querySelector('.slider-next');
  const pauseBtn = slider.querySelector('.slider-pause');
  const total   = slides.length;

  if (total <= 1) return;

  let current  = 0;
  let autoPlay = null;
  let isPaused = false;
  const interval = parseInt(slider.dataset.interval, 10) || 6000;

  /* ── Activate a slide ──────────────────────────────────── */
  function goTo(index) {
    slides[current].classList.remove('is-active');
    slides[current].setAttribute('aria-hidden', 'true');
    dots[current]?.classList.remove('is-active');
    dots[current]?.setAttribute('aria-selected', 'false');

    current = (index + total) % total;

    slides[current].classList.add('is-active');
    slides[current].setAttribute('aria-hidden', 'false');
    dots[current]?.classList.add('is-active');
    dots[current]?.setAttribute('aria-selected', 'true');
  }

  function next() { goTo(current + 1); }
  function prev() { goTo(current - 1); }

  /* ── Auto-play ─────────────────────────────────────────── */
  function startAuto() {
    if (isPaused) return;
    autoPlay = setInterval(next, interval);
  }

  function stopAuto() {
    clearInterval(autoPlay);
    autoPlay = null;
  }

  function togglePause() {
    isPaused = !isPaused;
    if (isPaused) {
      stopAuto();
      if (pauseBtn) {
        pauseBtn.setAttribute('aria-pressed', 'true');
        const iconPause = pauseBtn.querySelector('.icon-pause');
        const iconPlay  = pauseBtn.querySelector('.icon-play');
        if (iconPause) iconPause.style.display = 'none';
        if (iconPlay)  iconPlay.style.display  = 'block';
      }
    } else {
      startAuto();
      if (pauseBtn) {
        pauseBtn.setAttribute('aria-pressed', 'false');
        const iconPause = pauseBtn.querySelector('.icon-pause');
        const iconPlay  = pauseBtn.querySelector('.icon-play');
        if (iconPause) iconPause.style.display = 'block';
        if (iconPlay)  iconPlay.style.display  = 'none';
      }
    }
  }

  /* ── Controls ──────────────────────────────────────────── */
  prevBtn?.addEventListener('click', () => { stopAuto(); prev(); startAuto(); });
  nextBtn?.addEventListener('click', () => { stopAuto(); next(); startAuto(); });
  pauseBtn?.addEventListener('click', togglePause);

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => { stopAuto(); goTo(i); startAuto(); });
  });

  /* ── Keyboard ──────────────────────────────────────────── */
  slider.addEventListener('keydown', (e) => {
    const isRTL = document.documentElement.dir === 'rtl';
    if (e.key === 'ArrowLeft')  { stopAuto(); isRTL ? next() : prev(); startAuto(); }
    if (e.key === 'ArrowRight') { stopAuto(); isRTL ? prev() : next(); startAuto(); }
    if (e.key === ' ' || e.key === 'p') togglePause();
  });

  /* ── Touch / Swipe ─────────────────────────────────────── */
  let touchStartX = 0;
  let touchStartY = 0;

  slider.addEventListener('touchstart', (e) => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
  }, { passive: true });

  slider.addEventListener('touchend', (e) => {
    const dx = e.changedTouches[0].clientX - touchStartX;
    const dy = e.changedTouches[0].clientY - touchStartY;
    if (Math.abs(dx) < Math.abs(dy) || Math.abs(dx) < 40) return; // vertical swipe or too short
    stopAuto();
    const isRTL = document.documentElement.dir === 'rtl';
    if (dx > 0) { isRTL ? next() : prev(); }
    else        { isRTL ? prev() : next(); }
    startAuto();
  }, { passive: true });

  /* ── Pause on hover ────────────────────────────────────── */
  slider.addEventListener('mouseenter', stopAuto);
  slider.addEventListener('mouseleave', () => { if (!isPaused) startAuto(); });

  /* ── Pause when tab is hidden ──────────────────────────── */
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stopAuto();
    else if (!isPaused) startAuto();
  });

  /* ── Init ──────────────────────────────────────────────── */
  startAuto();
})();
