/**
 * Lazy Load Enhancement — Sawt Al Fikr
 * Adds IntersectionObserver fallback for browsers that don't natively support loading="lazy"
 */
(function () {
  'use strict';

  if ('loading' in HTMLImageElement.prototype) return; // Native support — done

  const lazyImages = document.querySelectorAll('img[loading="lazy"]');
  if (!lazyImages.length) return;

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        const img = entry.target;
        if (img.dataset.src) img.src = img.dataset.src;
        img.removeAttribute('loading');
        observer.unobserve(img);
      }
    });
  }, { rootMargin: '200px 0px' });

  lazyImages.forEach((img) => observer.observe(img));
})();
