(function () {
  'use strict';

  var header = document.getElementById('site-header');
  if (!header) return;

  var navToggle = header.querySelector('.nav-toggle');
  var searchToggle = header.querySelector('.search-toggle');
  var searchPanel = document.getElementById('header-search');
  if (!navToggle || !searchToggle || !searchPanel) return;

  var canHover = !!(window.matchMedia && window.matchMedia('(hover: hover)').matches);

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
    if (e.key !== 'Escape') return;

    var navOpen = header.classList.contains('menu-open');
    var searchOpen = !searchPanel.hidden;
    if (!navOpen && !searchOpen) return;

    setNav(false);
    setSearch(false);
    (searchOpen ? searchToggle : navToggle).focus();
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 991) setNav(false);
  });

  /* Tutup menu setelah tautan di dalamnya diklik (penting untuk tautan #anchor di halaman yang sama) */
  header.querySelectorAll('.primary-nav a').forEach(function (link) {
    link.addEventListener('click', function () {
      setNav(false);
      setSearch(false);

      /* Dropdown desktop ditutup paksa sampai kursor keluar. Hanya untuk perangkat yang bisa hover. */
      var parent = link.closest('.menu-item-has-children');
      if (canHover && parent && link.closest('.sub-menu')) {
        parent.classList.add('is-closed');
        parent.addEventListener('mouseleave', function release() {
          parent.classList.remove('is-closed');
          parent.removeEventListener('mouseleave', release);
        });
      }
      link.blur();
    });
  });

  function onScroll() {
    header.classList.toggle('is-scrolled', window.scrollY > 20);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

/* Filter pelatihan: kirim form otomatis saat dropdown berubah */
(function () {
  'use strict';

  var form = document.querySelector('.filter-form');
  if (!form) return;

  form.querySelectorAll('select').forEach(function (select) {
    select.addEventListener('change', function () {
      if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
      } else {
        form.submit();
      }
    });
  });
})();