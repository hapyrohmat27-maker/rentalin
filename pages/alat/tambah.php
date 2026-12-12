<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
require_once __DIR__ . '/_helper.php';
$pageTitle = 'Tambah Alat';
$activeMenu = 'alat';
$kategori = daftar_kategori();
$in = ['nama_alat' => '', 'id_kategori' => '', 'kategori_baru' => '', 'deskripsi' => '', 'stok_total' => '1', 'harga_sewa_per_hari' => '', 'status' => 'aktif'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifikasi();
    $in = alat_input($_POST);
    $errors = alat_validasi($in);
    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            $idk = alat_id_kategori($pdo, $in);
            $pdo->prepare('INSERT INTO alat (id_kategori, nama_alat, deskripsi, stok_total, stok_tersedia, harga_sewa_per_hari, status)
                           VALUES (?, ?, ?, ?, ?, ?, ?)')
                ->execute([$idk, $in['nama_alat'], $in['deskripsi'] ?: null, (int)$in['stok_total'], (int)$in['stok_total'], (float)$in['harga_sewa_per_hari'], $in['status']]);
            $pdo->commit();
            flash('sukses', 'Alat "' . $in['nama_alat'] . '" berhasil ditambahkan.');
            redirect('pages/alat/index.php');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log($ex->getMessage());
            $errors[] = 'Terjadi kesalahan saat menyimpan ke database.';
        }
    }
}
$judulTombol = 'Simpan alat';
require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head"><div><h1>Tambah Alat</h1><p>Isi data alat yang akan disewakan.</p></div></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
