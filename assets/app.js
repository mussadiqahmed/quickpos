// QuickPOS — small progressive enhancements. The site is fully usable without JS.
(function () {
  'use strict';

  // Smooth-scroll for in-page anchor links (native CSS scroll-behavior is the
  // baseline; this adds focus handling so keyboard users land on the target).
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      var id = link.getAttribute('href');
      if (id === '#' || id.length < 2) return;
      var target = document.querySelector(id);
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      target.setAttribute('tabindex', '-1');
      target.focus({ preventScroll: true });
      history.replaceState(null, '', id);
    });
  });

  // If the server re-rendered the page with validation errors, bring the first
  // bad field into view so the user sees why the submit didn't go through.
  var firstError = document.querySelector('[aria-invalid="true"]');
  if (firstError) {
    firstError.focus({ preventScroll: false });
  }
})();
