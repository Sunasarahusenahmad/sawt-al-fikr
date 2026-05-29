/**
 * Service Worker — Sawt Al Fikr PWA
 * Strategy: Cache-first for static assets, Network-first for HTML pages
 */

const CACHE_NAME    = 'sawt-al-fikr-v1';
const STATIC_CACHE  = 'sef-static-v1';
const DYNAMIC_CACHE = 'sef-dynamic-v1';

// Static assets to cache on install
const STATIC_ASSETS = [
  '/wp-content/themes/sawt-al-fikr/assets/css/main.css',
  '/wp-content/themes/sawt-al-fikr/assets/css/hero.css',
  '/wp-content/themes/sawt-al-fikr/assets/css/single.css',
  '/wp-content/themes/sawt-al-fikr/assets/css/dark-mode.css',
  '/wp-content/themes/sawt-al-fikr/assets/css/islamic-elements.css',
  '/wp-content/themes/sawt-al-fikr/assets/js/main.js',
  '/wp-content/themes/sawt-al-fikr/assets/images/placeholder.webp',
];

// ── Install ───────────────────────────────────────────────
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches
      .open(STATIC_CACHE)
      .then((cache) => cache.addAll(STATIC_ASSETS))
      .then(() => self.skipWaiting())
      .catch(() => {}) // Don't fail install if assets missing
  );
});

// ── Activate ──────────────────────────────────────────────
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches
      .keys()
      .then((keys) =>
        Promise.all(
          keys
            .filter((key) => key !== STATIC_CACHE && key !== DYNAMIC_CACHE)
            .map((key) => caches.delete(key))
        )
      )
      .then(() => self.clients.claim())
  );
});

// ── Fetch ─────────────────────────────────────────────────
self.addEventListener('fetch', (event) => {
  const { request } = event;
  const url = new URL(request.url);

  // Skip non-GET, admin, AJAX requests
  if (
    request.method !== 'GET' ||
    url.pathname.startsWith('/wp-admin') ||
    url.pathname.startsWith('/wp-json') ||
    url.pathname.includes('admin-ajax') ||
    url.searchParams.has('s') // search queries
  ) {
    return;
  }

  // Cache-first for static assets (CSS, JS, images, fonts)
  if (
    url.pathname.match(/\.(css|js|woff2?|ttf|otf|eot|svg|png|jpg|jpeg|webp|gif|ico)$/)
  ) {
    event.respondWith(
      caches.match(request).then((cached) => {
        if (cached) return cached;
        return fetch(request)
          .then((response) => {
            if (response.ok) {
              const clone = response.clone();
              caches.open(STATIC_CACHE).then((cache) => cache.put(request, clone));
            }
            return response;
          })
          .catch(() => new Response('', { status: 408 }));
      })
    );
    return;
  }

  // Network-first for HTML pages
  if (request.headers.get('accept')?.includes('text/html')) {
    event.respondWith(
      fetch(request)
        .then((response) => {
          if (response.ok) {
            const clone = response.clone();
            caches.open(DYNAMIC_CACHE).then((cache) => {
              cache.put(request, clone);
              // Limit dynamic cache size
              cache.keys().then((keys) => {
                if (keys.length > 50) cache.delete(keys[0]);
              });
            });
          }
          return response;
        })
        .catch(() =>
          // Offline fallback: serve cached version if available
          caches.match(request).then((cached) => {
            if (cached) return cached;
            // Return offline page placeholder
            return new Response(
              '<!DOCTYPE html><html dir="rtl" lang="ur"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>آف لائن — صوت الفکر</title><style>body{font-family:sans-serif;text-align:center;padding:3rem;direction:rtl;background:#f8f4ef;color:#2c2c2c}h1{color:#0d4f3c}p{color:#6b6b6b}</style></head><body><h1>صوت الفکر</h1><p>آپ فی الحال آف لائن ہیں۔ انٹرنیٹ کنکشن چیک کریں۔</p></body></html>',
              { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
            );
          })
        )
    );
  }
});
