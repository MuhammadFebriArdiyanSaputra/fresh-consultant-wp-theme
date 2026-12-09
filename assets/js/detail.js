/* Tab aktif mengikuti scroll */
(function () {
  'use strict';

  var tabLinks = Array.prototype.slice.call(document.querySelectorAll('.detail-tabs a'));
  if (!tabLinks.length || !('IntersectionObserver' in window)) return;

  var byId = {};
  var targets = [];
  tabLinks.forEach(function (link) {
    var id = link.getAttribute('href').slice(1);
    var section = document.getElementById(id);
    if (section) {
      byId[id] = link;
      targets.push(section);
    }
  });

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;

      tabLinks.forEach(function (link) {
        link.classList.remove('is-active');
        link.removeAttribute('aria-current');
      });

      var active = byId[entry.target.id];
      if (!active) return;
      active.classList.add('is-active');
      active.setAttribute('aria-current', 'true');

      var list = active.closest('ul');
      if (list && list.scrollWidth > list.clientWidth) {
        list.scrollTo({ left: active.offsetLeft - 24, behavior: 'smooth' });
      }
    });
  }, { rootMargin: '-35% 0px -60% 0px' });

  targets.forEach(function (section) { observer.observe(section); });
})();

/* Form pendaftaran cepat */
(function () {
  'use strict';

  var form = document.getElementById('enroll-form');
  if (!form || typeof freshEnroll === 'undefined') return;

  var submitBtn = document.getElementById('enroll-submit');
  var success = document.getElementById('enroll-success');
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var phoneRe = /^\+?[0-9]{8,15}$/;

  var stack = document.getElementById('toast-stack');
  if (!stack) {
    stack = document.createElement('div');
    stack.className = 'toast-stack';
    stack.id = 'toast-stack';
    stack.setAttribute('aria-live', 'polite');
    document.body.appendChild(stack);
  }

  function toast(message, type) {
    var el = document.createElement('div');
    el.className = 'toast toast--' + type;
    el.textContent = message;
    stack.appendChild(el);
    setTimeout(function () {
      el.classList.add('is-leaving');
      setTimeout(function () { el.remove(); }, 300);
    }, 4500);
  }

  function checkField(input) {
    var rules = (input.getAttribute('data-rules') || '').split('|').filter(Boolean);
    var value = input.value.trim();

    for (var i = 0; i < rules.length; i++) {
      if (rules[i] === 'required' && !value) return input.getAttribute('data-message') || 'Kolom ini wajib diisi.';
      if (!value) continue;
      if (rules[i] === 'email' && !emailRe.test(value)) return 'Format email tidak valid.';
      if (rules[i] === 'phone' && !phoneRe.test(value.replace(/[\s\-()]/g, ''))) return 'Nomor HP harus 8 sampai 15 digit.';
    }
    return '';
  }

  function setError(input, message) {
    var field = input.closest('.form-field');
    field.classList.add('has-error');
    input.setAttribute('aria-invalid', 'true');
    field.querySelector('.field-error').textContent = message;
  }

  function clearError(input) {
    var field = input.closest('.form-field');
    if (!field) return;
    field.classList.remove('has-error');
    input.removeAttribute('aria-invalid');
    var box = field.querySelector('.field-error');
    if (box) box.textContent = '';
  }

  function setBusy(busy) {
    submitBtn.disabled = busy;
    submitBtn.querySelector('span').textContent = busy ? 'Mengirim...' : 'Daftar Pelatihan Sekarang';
  }

  form.addEventListener('input', function (e) {
    if (e.target.hasAttribute && e.target.hasAttribute('data-rules')) clearError(e.target);
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    var firstInvalid = null;
    form.querySelectorAll('[data-rules]').forEach(function (input) {
      var message = checkField(input);
      if (message) {
        setError(input, message);
        if (!firstInvalid) firstInvalid = input;
      } else {
        clearError(input);
      }
    });
    if (firstInvalid) {
      firstInvalid.focus();
      return;
    }

    var data = new FormData(form);
    data.append('action', 'fresh_submit_enrollment');
    data.append('nonce', freshEnroll.nonce);

    setBusy(true);
    fetch(freshEnroll.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (res) {
        return res.json().catch(function () {
          return { success: false, data: { message: 'Terjadi kesalahan pada server.' } };
        });
      })
      .then(function (json) {
        if (json.success) {
          form.hidden = true;
          success.hidden = false;
          toast((json.data && json.data.message) || 'Pendaftaran berhasil dikirim.', 'success');
          return;
        }
        var info = json.data || {};
        toast(info.message || 'Pendaftaran gagal dikirim. Silakan coba lagi.', 'error');
        if (info.errors) {
          Object.keys(info.errors).forEach(function (name) {
            var input = form.elements[name];
            if (input) setError(input, info.errors[name]);
          });
        }
      })
      .catch(function () {
        toast('Koneksi bermasalah. Periksa jaringan Anda lalu coba lagi.', 'error');
      })
      .then(function () {
        setBusy(false);
      });
  });
})();