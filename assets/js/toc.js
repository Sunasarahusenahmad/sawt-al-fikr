/**
 * Table of Contents — Sawt Al Fikr
 * Auto-generates TOC from h2/h3 headings in .post-content
 */
(function () {
  'use strict';

  const content = document.querySelector('.post-content');
  const container = document.getElementById('toc-container');
  const nav = container?.querySelector('.toc-nav');
  if (!content || !container || !nav) return;

  const headings = content.querySelectorAll('h2, h3');
  if (headings.length < 3) return; // Only show TOC if 3+ headings

  const slugify = (text) =>
    text.toLowerCase().replace(/[^\w\u0600-\u06FF\s-]/g, '').trim().replace(/\s+/g, '-');

  const ul = document.createElement('ul');
  ul.className = 'toc-list';

  headings.forEach((h, i) => {
    if (!h.id) h.id = 'heading-' + slugify(h.textContent) + '-' + i;
    const li = document.createElement('li');
    li.className = 'toc-item toc-item--' + h.tagName.toLowerCase();
    li.innerHTML = '<a href="#' + h.id + '" class="toc-link">' + h.textContent + '</a>';
    ul.appendChild(li);
  });

  nav.appendChild(ul);
  container.removeAttribute('hidden');

  /* Active heading on scroll */
  const links = nav.querySelectorAll('.toc-link');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        links.forEach((link) => {
          link.classList.toggle('is-active', link.getAttribute('href') === '#' + entry.target.id);
        });
      }
    });
  }, { rootMargin: '0px 0px -70% 0px', threshold: 0 });

  headings.forEach((h) => observer.observe(h));

  /* Smooth scroll */
  links.forEach((link) => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      document.querySelector(link.getAttribute('href'))?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
})();
