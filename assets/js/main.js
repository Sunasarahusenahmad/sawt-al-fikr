/**
 * Main JS — Sawt Al Fikr
 * Core functionality: dark mode, sticky header, mobile menu, back-to-top, newsletter, search
 */
(function () {
  'use strict';

  /* ── Dark Mode ─────────────────────────────────────────── */
  const THEME_KEY = 'sef-theme';
  const html = document.documentElement;

  function applyTheme(theme) {
    html.setAttribute('data-theme', theme);
    const btn = document.getElementById('dark-mode-toggle');
    if (btn) btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
    localStorage.setItem(THEME_KEY, theme);
  }

  // Init from localStorage or system preference
  const savedTheme = localStorage.getItem(THEME_KEY);
  if (savedTheme) {
    applyTheme(savedTheme);
  } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
    applyTheme('dark');
  }

  document.getElementById('dark-mode-toggle')?.addEventListener('click', function () {
    const current = html.getAttribute('data-theme');
    applyTheme(current === 'dark' ? 'light' : 'dark');
  });

  /* ── Sticky Header ─────────────────────────────────────── */
  const header = document.getElementById('masthead');
  if (header) {
    const observer = new IntersectionObserver(
      ([entry]) => header.classList.toggle('is-sticky', !entry.isIntersecting),
      { threshold: 0, rootMargin: '-80px 0px 0px 0px' }
    );
    // Observe a sentinel element at top of page
    const sentinel = document.createElement('div');
    sentinel.style.cssText = 'position:absolute;top:0;left:0;height:1px;width:100%;pointer-events:none;';
    document.body.prepend(sentinel);
    observer.observe(sentinel);
  }

  /* ── Mobile Menu ───────────────────────────────────────── */
  const menuToggle  = document.getElementById('mobile-menu-toggle');
  const menuPanel   = document.getElementById('mobile-menu-panel');
  const menuClose   = document.getElementById('mobile-menu-close');
  const menuOverlay = document.getElementById('mobile-menu-overlay');

  function openMenu() {
    menuPanel?.removeAttribute('hidden');
    menuOverlay?.removeAttribute('hidden');
    menuPanel?.classList.add('is-open');
    menuToggle?.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    menuClose?.focus();
  }

  function closeMenu() {
    menuPanel?.classList.remove('is-open');
    menuToggle?.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    setTimeout(() => {
      menuPanel?.setAttribute('hidden', '');
      menuOverlay?.setAttribute('hidden', '');
    }, 300);
    menuToggle?.focus();
  }

  menuToggle?.addEventListener('click', openMenu);
  menuClose?.addEventListener('click', closeMenu);
  menuOverlay?.addEventListener('click', closeMenu);

  // Trap focus inside mobile menu
  menuPanel?.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeMenu();
    if (e.key === 'Tab') {
      const focusable = menuPanel.querySelectorAll('a, button, input, [tabindex]:not([tabindex="-1"])');
      const first = focusable[0], last = focusable[focusable.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* ── Back to Top ───────────────────────────────────────── */
  const btt = document.getElementById('back-to-top');
  if (btt) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 400) {
        btt.classList.add('visible');
        btt.removeAttribute('hidden');
      } else {
        btt.classList.remove('visible');
      }
    }, { passive: true });

    btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ── Toast Notification ────────────────────────────────── */
  window.SEF = window.SEF || {};
  window.SEF.showToast = function (msg, duration) {
    duration = duration || 3000;
    const toast = document.getElementById('sef-toast');
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), duration);
  };

  /* ── Copy Link Buttons ─────────────────────────────────── */
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-copy-link');
    if (!btn) return;
    const url = btn.dataset.url || window.location.href;
    if (navigator.clipboard) {
      navigator.clipboard.writeText(url).then(() => {
        window.SEF.showToast(typeof SEF !== 'undefined' ? SEF.strings.copied : 'کاپی ہو گیا!');
      });
    } else {
      const ta = document.createElement('textarea');
      ta.value = url;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      ta.remove();
      window.SEF.showToast(typeof SEF !== 'undefined' ? SEF.strings.copied : 'کاپی ہو گیا!');
    }
  });

  /* ── Print Button ──────────────────────────────────────── */
  document.addEventListener('click', (e) => {
    if (e.target.closest('.js-print')) window.print();
  });

  /* ── Bookmark Button (localStorage) ───────────────────── */
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-bookmark');
    if (!btn) return;
    const postId = btn.dataset.postId;
    if (!postId) return;
    const key = 'sef_bookmarks';
    let bookmarks = JSON.parse(localStorage.getItem(key) || '[]');
    const idx = bookmarks.indexOf(postId);
    if (idx === -1) {
      bookmarks.push(postId);
      btn.setAttribute('aria-pressed', 'true');
      btn.querySelector('svg')?.setAttribute('fill', 'var(--color-accent)');
      window.SEF.showToast('بک مارک ہو گیا!');
    } else {
      bookmarks.splice(idx, 1);
      btn.setAttribute('aria-pressed', 'false');
      btn.querySelector('svg')?.setAttribute('fill', 'none');
      window.SEF.showToast('بک مارک ہٹا دیا');
    }
    localStorage.setItem(key, JSON.stringify(bookmarks));
  });

  // Mark already-bookmarked on page load
  (function () {
    const bookmarks = JSON.parse(localStorage.getItem('sef_bookmarks') || '[]');
    document.querySelectorAll('.js-bookmark').forEach((btn) => {
      if (bookmarks.includes(btn.dataset.postId)) {
        btn.setAttribute('aria-pressed', 'true');
        btn.querySelector('svg')?.setAttribute('fill', 'var(--color-accent)');
      }
    });
  })();

  /* ── Newsletter Forms ──────────────────────────────────── */
  document.querySelectorAll('.sef-newsletter-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const msgEl  = form.querySelector('.newsletter-msg');
      const btn    = form.querySelector('button[type=submit]');
      const data   = new FormData(form);
      data.append('action', 'sef_newsletter_subscribe');
      data.append('nonce', form.dataset.nonce || (typeof SEF !== 'undefined' ? SEF.nonce : ''));

      if (btn) btn.disabled = true;
      if (msgEl) msgEl.textContent = typeof SEF !== 'undefined' ? SEF.strings.sending : 'بھیج رہے ہیں...';

      fetch(typeof SEF !== 'undefined' ? SEF.ajaxUrl : '/wp-admin/admin-ajax.php', { method: 'POST', body: data })
        .then((r) => r.json())
        .then(function (res) {
          if (btn) btn.disabled = false;
          if (msgEl) {
            msgEl.textContent = res.data?.message || (res.success ? (typeof SEF !== 'undefined' ? SEF.strings.subscribe : 'شکریہ!') : 'خرابی ہوئی');
            msgEl.className = 'newsletter-msg ' + (res.success ? 'success' : 'error');
          }
          if (res.success) form.reset();
        })
        .catch(function () {
          if (btn) btn.disabled = false;
          if (msgEl) { msgEl.textContent = typeof SEF !== 'undefined' ? SEF.strings.errorMsg : 'خرابی'; msgEl.className = 'newsletter-msg error'; }
        });
    });
  });

  /* ── View Count (AJAX) ─────────────────────────────────── */
  const viewsEl = document.getElementById('post-views-display');
  if (viewsEl && typeof SEF !== 'undefined' && SEF.postId) {
    const data = new FormData();
    data.append('action', 'sef_increment_views');
    data.append('nonce', SEF.nonce);
    data.append('post_id', SEF.postId);
    fetch(SEF.ajaxUrl, { method: 'POST', body: data })
      .then((r) => r.json())
      .then((res) => {
        if (res.success && res.data?.views) {
          const txt = viewsEl.childNodes[viewsEl.childNodes.length - 1];
          if (txt) txt.textContent = ' ' + res.data.views;
        }
      })
      .catch(() => {});
  }

  /* ── Smooth Scroll Anchors ─────────────────────────────── */
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ── Service Worker Registration (PWA) ────────────────── */
  if ('serviceWorker' in navigator && typeof SEF !== 'undefined') {
    navigator.serviceWorker
      .register(SEF.themeUrl + '/sw.js')
      .catch(() => {});
  }

  /* ── Navigation Dropdown Accessibility ────────────────── */
  document.querySelectorAll('.site-nav .has-children').forEach((link) => {
    link.addEventListener('click', function (e) {
      const parent = this.parentElement;
      const isOpen = parent.classList.contains('is-open');
      // Close all others
      document.querySelectorAll('.site-nav li.is-open').forEach((el) => el.classList.remove('is-open'));
      if (!isOpen) parent.classList.add('is-open');
      else parent.classList.remove('is-open');
    });

    // Keyboard: Enter/Space to toggle
    link.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        this.click();
      }
      if (e.key === 'Escape') {
        this.parentElement.classList.remove('is-open');
        this.focus();
      }
    });
  });

  // Close dropdowns on outside click
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.site-nav')) {
      document.querySelectorAll('.site-nav li.is-open').forEach((el) => el.classList.remove('is-open'));
    }
  });

})();
