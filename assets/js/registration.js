(function () {
  'use strict';

  var form = document.getElementById('register-form');
  if (!form || typeof freshReg === 'undefined') return;

  var steps = Array.prototype.slice.call(form.querySelectorAll('.form-step'));
  var bars = Array.prototype.slice.call(document.querySelectorAll('.progress__bar'));
  var stepNo = document.getElementById('progress-step');
  var stepName = document.getElementById('progress-name');
  var btnBack = document.getElementById('btn-back');
  var btnNext = document.getElementById('btn-next');
  var btnSubmit = document.getElementById('btn-submit');
  var btnAgain = document.getElementById('btn-again');
  var flow = document.getElementById('register-flow');
  var success = document.getElementById('register-success');
  var toastStack = document.getElementById('toast-stack');

  var names = ['Kebutuhan Pelatihan', 'Data Kontak', 'Konfirmasi'];
  var last = steps.length - 1;
  var current = 0;

  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var phoneRe = /^\+?[0-9]{8,15}$/;

  var summaryFields = [
    ['judul', 'Judul pelatihan'],
    ['jumlah', 'Jumlah peserta'],
    ['perusahaan', 'Nama perusahaan'],
    ['pic', 'Penanggung jawab'],
    ['jabatan', 'Jabatan'],
    ['email', 'Email'],
    ['telepon', 'Telepon'],
    ['metode', 'Metode'],
    ['tanggal', 'Perkiraan tanggal']
  ];

  /* Notifikasi */
  function toast(message, type) {
    var el = document.createElement('div');
    el.className = 'toast toast--' + type;
    el.textContent = message;
    toastStack.appendChild(el);
    setTimeout(function () {
      el.classList.add('is-leaving');
      setTimeout(function () { el.remove(); }, 300);
    }, 4500);
  }

  /* Validasi */
  function today() {
    var d = new Date();
    var m = ('0' + (d.getMonth() + 1)).slice(-2);
    var day = ('0' + d.getDate()).slice(-2);
    return d.getFullYear() + '-' + m + '-' + day;
  }

  function checkField(input) {
    var rules = (input.getAttribute('data-rules') || '').split('|').filter(Boolean);
    var value = input.type === 'checkbox' ? (input.checked ? '1' : '') : input.value.trim();

    for (var i = 0; i < rules.length; i++) {
      var rule = rules[i];
      if (rule === 'required' && !value) {
        return input.getAttribute('data-message') || 'Kolom ini wajib diisi.';
      }
      if (!value) continue;
      if (rule === 'email' && !emailRe.test(value)) return 'Format email tidak valid.';
      if (rule === 'phone' && !phoneRe.test(value.replace(/[\s\-()]/g, ''))) return 'Nomor telepon harus 8 sampai 15 digit.';
      if (rule === 'number' && !/^[1-9][0-9]{0,4}$/.test(value)) return 'Masukkan jumlah peserta berupa angka lebih dari 0.';
      if (rule === 'future' && value < today()) return 'Tanggal tidak boleh sebelum hari ini.';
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

  /* Mengembalikan input pertama yang tidak valid, atau null */
  function validateStep(index) {
    var firstInvalid = null;
    steps[index].querySelectorAll('[data-rules]').forEach(function (input) {
      var message = checkField(input);
      if (message) {
        setError(input, message);
        if (!firstInvalid) firstInvalid = input;
      } else {
        clearError(input);
      }
    });
    if (firstInvalid) firstInvalid.focus();
    return firstInvalid;
  }

  /* Langkah */
  function buildSummary() {
    var dl = document.getElementById('summary');
    dl.innerHTML = '';
    summaryFields.forEach(function (pair) {
      var el = form.elements[pair[0]];
      var value = '';
      if (el && el.value) {
        value = el.tagName === 'SELECT' ? el.options[el.selectedIndex].text : el.value.trim();
      }
      var dt = document.createElement('dt');
      dt.textContent = pair[1];
      var dd = document.createElement('dd');
      dd.textContent = value || '-';
      dl.appendChild(dt);
      dl.appendChild(dd);
    });
  }

  function show(index, focusFirst) {
    current = index;
    steps.forEach(function (step, i) {
      step.classList.toggle('is-active', i === index);
    });
    bars.forEach(function (bar, i) {
      bar.classList.toggle('is-active', i <= index);
    });
    stepNo.textContent = String(index + 1);
    stepName.textContent = names[index];
    btnBack.hidden = index === 0;
    btnNext.hidden = index === last;
    btnSubmit.hidden = index !== last;
    if (index === last) buildSummary();

    if (focusFirst) {
      var first = steps[index].querySelector('input, select, textarea');
      if (first) first.focus({ preventScroll: true });
    }
  }

  function goNext() {
    if (validateStep(current)) return;
    if (current < last) show(current + 1, true);
  }

  /* Kirim */
  function setBusy(busy) {
    btnSubmit.disabled = busy;
    btnSubmit.querySelector('span').textContent = busy ? 'Mengirim...' : 'Kirim Pendaftaran';
  }

  function showSuccess(message) {
    flow.hidden = true;
    success.hidden = false;
    toast(message || 'Pendaftaran berhasil dikirim.', 'success');
  }

  function handleFailure(info) {
    toast(info.message || 'Pendaftaran gagal dikirim. Silakan coba lagi.', 'error');
    if (!info.errors) return;

    var firstStep = -1;
    Object.keys(info.errors).forEach(function (name) {
      var input = form.elements[name];
      if (!input) return;
      setError(input, info.errors[name]);
      var index = steps.indexOf(input.closest('.form-step'));
      if (firstStep === -1 || index < firstStep) firstStep = index;
    });
    if (firstStep > -1) show(firstStep, false);
  }

  function submitForm() {
    if (validateStep(last)) return;

    var data = new FormData(form);
    data.append('action', 'fresh_submit_registration');
    data.append('nonce', freshReg.nonce);

    setBusy(true);
    fetch(freshReg.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (res) {
        return res.json().catch(function () {
          return { success: false, data: { message: 'Terjadi kesalahan pada server.' } };
        });
      })
      .then(function (json) {
        if (json.success) {
          showSuccess(json.data && json.data.message);
        } else {
          handleFailure(json.data || {});
        }
      })
      .catch(function () {
        toast('Koneksi bermasalah. Periksa jaringan Anda lalu coba lagi.', 'error');
      })
      .then(function () {
        setBusy(false);
      });
  }

  /* Event */
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (current < last) {
      goNext();
    } else {
      submitForm();
    }
  });

  btnNext.addEventListener('click', goNext);
  btnBack.addEventListener('click', function () {
    if (current > 0) show(current - 1, true);
  });

  function onEdit(e) {
    if (e.target.hasAttribute && e.target.hasAttribute('data-rules')) clearError(e.target);
  }
  form.addEventListener('input', onEdit);
  form.addEventListener('change', onEdit);

  btnAgain.addEventListener('click', function () {
    form.reset();
    form.querySelectorAll('[data-rules]').forEach(clearError);
    success.hidden = true;
    flow.hidden = false;
    show(0, true);
  });

  var dateInput = form.elements.tanggal;
  if (dateInput) dateInput.min = today();

  show(0, false);
})();