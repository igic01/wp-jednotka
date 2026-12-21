/* Before/after slider: the range input moves the edge between the two images. */
(() => {
  'use strict';
  document.addEventListener('input', event => {
    const compare = event.target.closest?.('[data-compare]');
    if (compare) compare.style.setProperty('--pos', `${event.target.value}%`);
  });
})();
