/* Ezy AI Performance Optimizer – Frontend */
/* global ezyAiPerf */
(function () {
  'use strict';

  /* Send RUM data saved from CWV snippet */
  if (typeof ezyAiPerf === 'undefined') return;

  /* Lazy-load images using IntersectionObserver */
  if ('IntersectionObserver' in window) {
    var lazyImages = document.querySelectorAll('img[data-src]');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var img = entry.target;
          img.src = img.dataset.src;
          if (img.dataset.srcset) img.srcset = img.dataset.srcset;
          img.removeAttribute('data-src');
          io.unobserve(img);
        }
      });
    }, { rootMargin: '200px' });
    lazyImages.forEach(function (img) { io.observe(img); });
  }

  /* Device hint stored in localStorage for server to read on next req */
  try {
    localStorage.setItem('ezy_device', ezyAiPerf.device);
  } catch (e) {}

}());
