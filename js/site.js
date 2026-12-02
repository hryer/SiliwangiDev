/* Public site: mobile menu, sticky header state, project details dialog. */
(function () {
  'use strict';

  // Mobile menu
  var toggle = document.querySelector('[data-nav-toggle]');
  var nav = toggle && document.getElementById(toggle.getAttribute('aria-controls'));
  function setNav(open) {
    if (!toggle || !nav) return;
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    nav.classList.toggle('is-open', open);
  }
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      setNav(toggle.getAttribute('aria-expanded') !== 'true');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) setNav(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setNav(false);
        toggle.focus();
      }
    });
  }

  // Header border once the page is scrolled
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Project details dialog
  var dialog = document.getElementById('project-dialog');
  if (dialog && typeof dialog.showModal === 'function') {
    var img = dialog.querySelector('[data-project-img]');
    var title = dialog.querySelector('[data-project-title]');
    var cat = dialog.querySelector('[data-project-cat]');
    var desc = dialog.querySelector('[data-project-desc]');
    var link = dialog.querySelector('[data-project-link]');
    var opener = null;

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-project-open]');
      if (!btn) return;
      e.preventDefault();
      opener = btn;
      img.src = btn.getAttribute('data-image');
      img.alt = btn.getAttribute('data-title');
      title.textContent = btn.getAttribute('data-title');
      cat.textContent = btn.getAttribute('data-category');
      desc.textContent = btn.getAttribute('data-description');
      var href = btn.getAttribute('data-link');
      link.hidden = !href;
      if (href) link.href = href;
      dialog.showModal();
    });
    dialog.addEventListener('click', function (e) {
      if (e.target === dialog || e.target.closest('[data-dialog-close]')) dialog.close();
    });
    dialog.addEventListener('close', function () {
      if (opener) opener.focus();
    });
  }
})();
