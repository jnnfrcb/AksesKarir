// Script bersama AksesKarir: logout, menu navbar + filter/pencarian daftar
document.addEventListener('DOMContentLoaded', function () {
  // ---- Keluar: kirim form POST /logout (login diproses Laravel) ----
  var logoutForm = document.getElementById('logout-form');
  document.querySelectorAll('[data-logout]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (!logoutForm) return;
      e.preventDefault();
      logoutForm.submit();
    });
  });

  // ---- Navbar (hamburger) : pop up di atas halaman ----
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.getElementById('menu');
  if (toggle && menu) {
    function setOpen(open) {
      menu.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    }
    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      setOpen(!menu.classList.contains('is-open'));
    });
    document.addEventListener('click', function (e) {
      if (!menu.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { setOpen(false); toggle.focus(); }
    });
  }

  // ---- Filter + pencarian ----
  var scope = document.querySelector('[data-list]');
  if (!scope) return;
  var items = scope.querySelectorAll('[data-type]');
  var search = document.querySelector('[data-search]');
  var chips = document.querySelectorAll('[data-filter]');
  var empty = document.querySelector('[data-empty]');
  var active = 'semua';

  function apply() {
    var q = search ? search.value.trim().toLowerCase() : '';
    var shown = 0;
    items.forEach(function (el) {
      var okType = active === 'semua' || el.dataset.type === active;
      var okText = !q || el.textContent.toLowerCase().indexOf(q) !== -1;
      var show = okType && okText;
      el.classList.toggle('is-hidden', !show);
      if (show) shown++;
    });
    if (empty) empty.classList.toggle('is-hidden', shown !== 0);
  }

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      active = chip.dataset.filter;
      chips.forEach(function (c) {
        var on = c === chip;
        c.classList.toggle('is-active', on);
        c.setAttribute('aria-pressed', String(on));
      });
      apply();
    });
  });
  if (search) search.addEventListener('input', apply);
});


// ================= Fitur Aksesibilitas (tambahan) =================
// Tombol aksesibilitas mengambang + pilihan ragam disabilitas.
// Pilihan disimpan di localStorage dan dipakai di semua halaman lewat html[data-akses].
(function () {
  var KEY = 'aksesKarirMode';
  var MODES = {
    tunarungu: 'Tunarungu',
    tunadaksa: 'Tunadaksa',
    lowvision: 'Low Vision'
  };
  var root = document.documentElement;

  function getMode() {
    try {
      var m = localStorage.getItem(KEY);
      return MODES[m] ? m : 'none';
    } catch (e) { return 'none'; }
  }

  function applyMode(mode) {
    if (MODES[mode]) root.setAttribute('data-akses', mode);
    else root.removeAttribute('data-akses');
    try {
      if (MODES[mode]) localStorage.setItem(KEY, mode);
      else localStorage.removeItem(KEY);
    } catch (e) {}
  }

  // Terapkan secepat mungkin (kalau snippet di <head> belum jalan)
  applyMode(getMode());

  function el(tag, attrs, html) {
    var n = document.createElement(tag);
    Object.keys(attrs || {}).forEach(function (k) { n.setAttribute(k, attrs[k]); });
    if (html) n.innerHTML = html;
    return n;
  }

  document.addEventListener('DOMContentLoaded', function () {
    var ICON = '<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' +
      '<path d="M12 2c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2z"/></svg>';
    var CLOSE = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" ' +
      'stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';

    // Tombol aksesibilitas
    var fab = el('button', {
      type: 'button',
      'class': 'akses-fab',
      'aria-haspopup': 'dialog',
      'aria-label': 'Pengaturan aksesibilitas'
    }, ICON);

    // Dialog pilih jenis disabilitas
    var dialog = el('div', {
      'class': 'akses-dialog',
      role: 'dialog',
      'aria-modal': 'true',
      'aria-labelledby': 'akses-judul'
    });
    var box = el('div', { 'class': 'akses-dialog__box' });
    box.appendChild(el('h2', { 'class': 'akses-dialog__title', id: 'akses-judul' }, 'Pilih jenis disabilitas Anda'));
    var options = [
      ['tunarungu', 'Tunarungu'],
      ['tunadaksa', 'Tunadaksa'],
      ['lowvision', 'Low Vision'],
      ['none', 'Tidak Disabilitas']
    ];
    var buttons = options.map(function (o) {
      var b = el('button', { type: 'button', 'class': 'btn', 'data-akses-pilih': o[0], 'aria-pressed': 'false' });
      b.textContent = o[1];
      box.appendChild(b);
      return b;
    });
    var closeBtn = el('button', { type: 'button', 'class': 'akses-dialog__close', 'aria-label': 'Tutup pengaturan aksesibilitas' }, CLOSE);
    dialog.appendChild(closeBtn);
    dialog.appendChild(box);

    // Notifikasi visual + pengumuman untuk screen reader
    var toast = el('div', { 'class': 'akses-toast', role: 'status', 'aria-live': 'polite' });

    document.body.appendChild(fab);
    document.body.appendChild(dialog);
    document.body.appendChild(toast);

    var toastTimer;
    function notify(text) {
      toast.textContent = '';
      // jeda singkat supaya screen reader selalu membacakan ulang
      setTimeout(function () { toast.textContent = text; }, 30);
      toast.classList.add('is-show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { toast.classList.remove('is-show'); }, 3000);
    }

    function refresh() {
      var cur = getMode();
      buttons.forEach(function (b) {
        b.setAttribute('aria-pressed', String(b.dataset.aksesPilih === cur));
      });
    }

    var lastFocus = null;
    function openDialog() {
      lastFocus = document.activeElement;
      refresh();
      dialog.classList.add('is-open');
      document.body.classList.add('akses-lock');
      fab.setAttribute('aria-expanded', 'true');
      var cur = buttons.filter(function (b) { return b.getAttribute('aria-pressed') === 'true'; })[0];
      (cur || buttons[0]).focus();
    }
    function closeDialog() {
      dialog.classList.remove('is-open');
      document.body.classList.remove('akses-lock');
      fab.setAttribute('aria-expanded', 'false');
      (lastFocus && lastFocus.focus ? lastFocus : fab).focus();
    }

    fab.addEventListener('click', openDialog);
    closeBtn.addEventListener('click', closeDialog);
    buttons.forEach(function (b) {
      b.addEventListener('click', function () {
        var mode = b.dataset.aksesPilih;
        applyMode(mode);
        refresh();
        closeDialog();
        notify(MODES[mode] ? 'Mode ' + MODES[mode] + ' aktif' : 'Tampilan standar aktif');
      });
    });

    // Esc menutup, Tab terkunci di dalam dialog
    dialog.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { e.preventDefault(); closeDialog(); return; }
      if (e.key !== 'Tab') return;
      var f = [closeBtn].concat(buttons);
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    // Klik di area kosong dialog menutup
    dialog.addEventListener('click', function (e) { if (e.target === dialog) closeDialog(); });

    refresh();

    // Pesan dari server (error validasi / berhasil)
    var pesan = document.querySelector('[data-pesan]');
    if (pesan) notify(pesan.getAttribute('data-pesan'));
  });
})();
