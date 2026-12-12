(function () {
  'use strict';
  var rp = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };
  var hari = function (a, b) {
    if (!a || !b) return NaN;
    return Math.round((new Date(b + 'T00:00:00') - new Date(a + 'T00:00:00')) / 86400000);
  };

  // Sidebar mobile
  var sb = document.getElementById('sidebar'), sc = document.getElementById('scrim'), tg = document.getElementById('menuToggle');
  if (sb && tg) {
    var tutup = function () { sb.classList.remove('open'); sc.classList.remove('show'); };
    tg.addEventListener('click', function () { sb.classList.toggle('open'); sc.classList.toggle('show'); });
    sc.addEventListener('click', tutup);
  }

  // Konfirmasi sebelum aksi berbahaya
  document.querySelectorAll('form[data-konfirmasi]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.confirm(f.getAttribute('data-konfirmasi'))) e.preventDefault();
    });
  });

  // Notifikasi hilang otomatis
  document.querySelectorAll('.alert-sukses').forEach(function (a) {
    setTimeout(function () { a.style.display = 'none'; }, 6000);
  });

  // Hitung biaya penyewaan
  var fs = document.getElementById('formSewa');
  if (fs) {
    var sel = fs.querySelector('[name=id_alat]'), jml = fs.querySelector('[name=jumlah]');
    var t1 = fs.querySelector('[name=tanggal_sewa]'), t2 = fs.querySelector('[name=tanggal_rencana_kembali]');
    var hitung = function () {
      var opt = sel.options[sel.selectedIndex];
      var harga = opt ? parseFloat(opt.getAttribute('data-harga') || 0) : 0;
      var stok = opt ? opt.getAttribute('data-stok') : '-';
      var d = hari(t1.value, t2.value), j = parseInt(jml.value, 10) || 0;
      var ok = d >= 1;
      document.getElementById('rHarga').textContent = harga ? rp(harga) : '-';
      document.getElementById('rStok').textContent = stok || '-';
      document.getElementById('rDurasi').textContent = ok ? d + ' hari' : '-';
      document.getElementById('rTotal').textContent = (ok && harga && j > 0) ? rp(harga * d * j) : '-';
      t2.setCustomValidity(t1.value && t2.value && !ok ? 'Tanggal kembali harus setelah tanggal sewa.' : '');
    };
    ['change', 'input'].forEach(function (ev) { fs.addEventListener(ev, hitung); });
    hitung();
  }

  // Hitung denda pengembalian
  var fk = document.getElementById('formKembali');
  if (fk) {
    var tgl = fk.querySelector('[name=tanggal_kembali_aktual]');
    var rencana = fk.getAttribute('data-rencana'), biaya = parseFloat(fk.getAttribute('data-biaya')), tarif = parseFloat(fk.getAttribute('data-tarif'));
    var hitungK = function () {
      var tl = Math.max(0, hari(rencana, tgl.value));
      if (isNaN(tl)) tl = 0;
      var denda = tl * tarif;
      document.getElementById('kTerlambat').textContent = tl + ' hari';
      document.getElementById('kDenda').textContent = rp(denda);
      document.getElementById('kTotal').textContent = rp(biaya + denda);
    };
    tgl.addEventListener('input', hitungK); tgl.addEventListener('change', hitungK);
    hitungK();
  }
})();
