<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
require_once __DIR__ . '/_helper.php';
$pageTitle = 'Edit Alat';
$activeMenu = 'alat';
$id = (int)($_GET['id'] ?? 0);

$st = db()->prepare('SELECT * FROM alat WHERE id_alat = ?');
$st->execute([$id]);
$alat = $st->fetch();
if (!$alat) {
    flash('gagal', 'Data alat tidak ditemukan.');
    redirect('pages/alat/index.php');
}
$kategori = daftar_kategori();
$errors = [];
$in = [
    'nama_alat' => $alat['nama_alat'], 'id_kategori' => $alat['id_kategori'], 'kategori_baru' => '',
    'deskripsi' => (string)$alat['deskripsi'], 'stok_total' => $alat['stok_total'],
    'harga_sewa_per_hari' => (string)(float)$alat['harga_sewa_per_hari'], 'status' => $alat['status'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifikasi();
    $in = alat_input($_POST);
    $errors = alat_validasi($in);
    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            $lock = $pdo->prepare('SELECT stok_total, stok_tersedia FROM alat WHERE id_alat = ? FOR UPDATE');
            $lock->execute([$id]);
            $now = $lock->fetch();
            $disewa = (int)$now['stok_total'] - (int)$now['stok_tersedia'];
            $stokBaru = (int)$in['stok_total'];
            if ($stokBaru < $disewa) {
                $pdo->rollBack();
                $errors[] = "Stok total tidak boleh kurang dari jumlah yang sedang disewa ($disewa unit).";
            } else {
                $idk = alat_id_kategori($pdo, $in);
                $pdo->prepare('UPDATE alat SET id_kategori=?, nama_alat=?, deskripsi=?, stok_total=?, stok_tersedia=?, harga_sewa_per_hari=?, status=? WHERE id_alat=?')
                    ->execute([$idk, $in['nama_alat'], $in['deskripsi'] ?: null, $stokBaru, $stokBaru - $disewa, (float)$in['harga_sewa_per_hari'], $in['status'], $id]);
                $pdo->commit();
                flash('sukses', 'Data alat "' . $in['nama_alat'] . '" berhasil diperbarui.');
                redirect('pages/alat/index.php');
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log($ex->getMessage());
            $errors[] = 'Terjadi kesalahan saat menyimpan ke database.';
        }
    }
}
$judulTombol = 'Simpan perubahan';
require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head"><div><h1>Edit Alat</h1><p>Ubah data alat #<?= e($id) ?>. Stok yang sedang disewa tetap terjaga.</p></div></div>
<?php require __DIR__ . '/_form.php'; ?>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
