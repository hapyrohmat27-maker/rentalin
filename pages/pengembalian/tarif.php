<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
wajib_post();
$tarif = trim((string)($_POST['tarif'] ?? ''));
if (!is_numeric($tarif) || (float)$tarif < 0) {
    flash('gagal', 'Tarif denda harus berupa angka 0 atau lebih.');
} else {
    db()->prepare("INSERT INTO konfigurasi (kunci, nilai) VALUES ('tarif_denda_per_hari', ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)")
        ->execute([(string)(float)$tarif]);
    flash('sukses', 'Tarif denda diperbarui menjadi ' . rupiah($tarif) . ' per hari.');
}
redirect('pages/pengembalian/index.php');
