<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
wajib_post();
$id = (int)($_POST['id'] ?? 0);
$pdo = db();

$st = $pdo->prepare('SELECT nama_alat FROM alat WHERE id_alat = ?');
$st->execute([$id]);
$nama = $st->fetchColumn();

if ($nama === false) {
    flash('gagal', 'Data alat tidak ditemukan.');
} else {
    $c = $pdo->prepare('SELECT COUNT(*) FROM penyewaan WHERE id_alat = ?');
    $c->execute([$id]);
    if ((int)$c->fetchColumn() > 0) {
        flash('gagal', 'Alat "' . $nama . '" sudah punya riwayat penyewaan dan tidak bisa dihapus. Ubah statusnya menjadi Nonaktif.');
    } else {
        try {
            $pdo->prepare('DELETE FROM alat WHERE id_alat = ?')->execute([$id]);
            flash('sukses', 'Alat "' . $nama . '" berhasil dihapus.');
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            flash('gagal', 'Alat tidak dapat dihapus.');
        }
    }
}
redirect('pages/alat/index.php');
