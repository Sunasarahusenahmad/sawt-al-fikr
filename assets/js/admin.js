/**
 * Admin JS — Sawt Al Fikr
 * Customizer live preview + admin enhancements
 */
(function ($) {
  'use strict';

  // Customizer live preview
  if (typeof wp !== 'undefined' && wp.customize) {
    wp.customize('sef_color_primary', function (value) {
      value.bind(function (newval) {
        document.documentElement.style.setProperty('--color-primary', newval);
      });
    });
    wp.customize('sef_color_accent', function (value) {
      value.bind(function (newval) {
        document.documentElement.style.setProperty('--color-accent', newval);
      });
    });
    wp.customize('sef_body_font_size', function (value) {
      value.bind(function (newval) {
        document.documentElement.style.setProperty('--font-size-base', newval + 'px');
      });
    });
  }

})(typeof jQuery !== 'undefined' ? jQuery : { fn: {} });
