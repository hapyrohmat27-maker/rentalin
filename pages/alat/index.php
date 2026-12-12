<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Data Alat';
$activeMenu = 'alat';

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT a.*, k.nama_kategori FROM alat a JOIN kategori k ON k.id_kategori = a.id_kategori';
$par = [];
if ($q !== '') {
    $sql .= ' WHERE a.nama_alat LIKE ? OR k.nama_kategori LIKE ?';
    $par = ['%' . $q . '%', '%' . $q . '%'];
}
$sql .= ' ORDER BY a.id_alat DESC';
$st = db()->prepare($sql);
$st->execute($par);
$data = $st->fetchAll();

require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head">
    <div><h1>Data Alat</h1><p>Kelola alat, kategori, stok, dan harga sewa.</p></div>
    <a class="btn" href="<?= e(url('pages/alat/tambah.php')) ?>"><?= icon('plus') ?> Tambah alat</a>
</div>
<div class="card">
    <form method="get" class="search" style="margin-bottom:1rem">
        <input type="search" name="q" placeholder="Cari nama alat atau kategori" value="<?= e($q) ?>" aria-label="Cari alat">
        <button class="btn" type="submit"><?= icon('cari') ?> Cari</button>
        <?php if ($q !== ''): ?><a class="btn btn-light" href="<?= e(url('pages/alat/index.php')) ?>">Reset</a><?php endif; ?>
    </form>
    <div class="table-wrap">
    <table>
        <thead><tr><th>ID</th><th>Nama alat</th><th>Kategori</th><th class="num">Stok (tersedia/total)</th><th class="num">Harga/hari</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (!$data): ?>
            <tr><td colspan="7" class="kosong"><?= $q !== '' ? 'Tidak ada alat yang cocok dengan pencarian.' : 'Belum ada alat. Klik Tambah alat untuk memulai.' ?></td></tr>
        <?php endif; ?>
        <?php foreach ($data as $r):
            if ($r['status'] === 'nonaktif') $b = badge('Nonaktif', 'abu');
            elseif ((int)$r['stok_tersedia'] > 0) $b = badge('Tersedia', 'hijau');
            else $b = badge('Stok habis', 'merah'); ?>
            <tr>
                <td><?= e($r['id_alat']) ?></td>
                <td><strong><?= e($r['nama_alat']) ?></strong><?php if ($r['deskripsi']): ?><div class="hint"><?= e(potong_teks($r['deskripsi'], 70)) ?></div><?php endif; ?></td>
                <td><?= e($r['nama_kategori']) ?></td>
                <td class="num"><?= e($r['stok_tersedia']) ?> / <?= e($r['stok_total']) ?></td>
                <td class="num"><?= e(rupiah($r['harga_sewa_per_hari'])) ?></td>
                <td><?= $b ?></td>
                <td><div class="aksi">
                    <a class="btn btn-light btn-sm" href="<?= e(url('pages/alat/edit.php?id=' . $r['id_alat'])) ?>"><?= icon('edit', 15) ?> Edit</a>
                    <form method="post" action="<?= e(url('pages/alat/hapus.php')) ?>" data-konfirmasi="Hapus alat '<?= e($r['nama_alat']) ?>'? Tindakan ini tidak bisa dibatalkan.">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id_alat']) ?>">
                        <button class="btn btn-danger btn-sm" type="submit"><?= icon('hapus', 15) ?> Hapus</button>
                    </form>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
