(function () {
  'use strict';

  var header = document.getElementById('site-header');
  if (!header) return;

  var navToggle = header.querySelector('.nav-toggle');
  var searchToggle = header.querySelector('.search-toggle');
  var searchPanel = document.getElementById('header-search');
  
  function setNav(open) {
    header.classList.toggle('menu-open', open);
    navToggle.setAttribute('aria-expanded', String(open));
    navToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
  }

  function setSearch(open) {
    searchPanel.hidden = !open;
    searchToggle.setAttribute('aria-expanded', String(open));
    if (open) {
      var input = searchPanel.querySelector('input[type="search"]');
      if (input) input.focus();
    }
  }

  navToggle.addEventListener('click', function () {
    setNav(!header.classList.contains('menu-open'));
  });

  searchToggle.addEventListener('click', function () {
    setSearch(searchPanel.hidden);
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      setNav(false);
      setSearch(false);
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 991) setNav(false);
  });

  function onScroll() {
    header.classList.toggle('is-scrolled', window.scrollY > 20);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

(function () {
  'use strict';

  var form = document.querySelector('.filter-form');
  if (!form) return;

  form.querySelectorAll('select').forEach(function (select) {
    select.addEventListener('change', function () {
      form.submit();
    });
  });
})();