<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Detail Transaksi';
$activeMenu = $activeMenu ?? 'penyewaan';
$id = (int)($_GET['id'] ?? 0);

$st = db()->prepare("SELECT p.*, pw.nama_penyewa, pw.no_telepon, a.nama_alat, k.nama_kategori,
                            pg.tanggal_kembali_aktual, pg.hari_terlambat, pg.tarif_denda_per_hari, pg.total_denda, pg.total_pembayaran
                     FROM penyewaan p
                     JOIN penyewa pw ON pw.id_penyewa = p.id_penyewa
                     JOIN alat a ON a.id_alat = p.id_alat
                     JOIN kategori k ON k.id_kategori = a.id_kategori
                     LEFT JOIN pengembalian pg ON pg.id_penyewaan = p.id_penyewaan
                     WHERE p.id_penyewaan = ?");
$st->execute([$id]);
$r = $st->fetch();
if (!$r) {
    flash('gagal', 'Transaksi tidak ditemukan.');
    redirect('pages/penyewaan/index.php');
}
require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head">
    <div><h1>Transaksi <?= e($r['kode_transaksi']) ?></h1><p>Dibuat pada <?= e(tanggal_id($r['created_at'])) ?></p></div>
    <div class="aksi">
        <a class="btn btn-light" href="<?= e(url('pages/penyewaan/index.php')) ?>"><?= icon('balik') ?> Kembali</a>
        <?php if ($r['status'] === 'aktif'): ?>
            <a class="btn" href="<?= e(url('pages/pengembalian/proses.php?id=' . $r['id_penyewaan'])) ?>"><?= icon('kembali') ?> Proses pengembalian</a>
        <?php endif; ?>
    </div>
</div>
<div class="card">
    <h2 class="card-title">Data penyewaan</h2>
    <dl class="detail">
        <dt>Status</dt><dd><?= status_pengembalian($r) ?></dd>
        <dt>Penyewa</dt><dd><?= e($r['nama_penyewa']) ?> (<?= e($r['no_telepon']) ?>)</dd>
        <dt>Alat</dt><dd><?= e($r['nama_alat']) ?> &ndash; <?= e($r['nama_kategori']) ?></dd>
        <dt>Jumlah unit</dt><dd><?= e($r['jumlah']) ?></dd>
        <dt>Tanggal sewa</dt><dd><?= e(tanggal_id($r['tanggal_sewa'])) ?></dd>
        <dt>Rencana kembali</dt><dd><?= e(tanggal_id($r['tanggal_rencana_kembali'])) ?></dd>
        <dt>Durasi</dt><dd><?= e($r['durasi_hari']) ?> hari</dd>
        <dt>Harga per hari</dt><dd><?= e(rupiah($r['harga_per_hari'])) ?></dd>
        <dt>Biaya sewa</dt><dd><?= e(rupiah($r['total_biaya_sewa'])) ?> (<?= e(rupiah($r['harga_per_hari'])) ?> &times; <?= e($r['durasi_hari']) ?> hari &times; <?= e($r['jumlah']) ?> unit)</dd>
    </dl>
</div>
<?php if ($r['status'] === 'selesai'): ?>
<div class="card">
    <h2 class="card-title">Data pengembalian</h2>
    <dl class="detail">
        <dt>Tanggal kembali aktual</dt><dd><?= e(tanggal_id($r['tanggal_kembali_aktual'])) ?></dd>
        <dt>Keterlambatan</dt><dd><?= e($r['hari_terlambat']) ?> hari</dd>
        <dt>Tarif denda per hari</dt><dd><?= e(rupiah($r['tarif_denda_per_hari'])) ?></dd>
        <dt>Total denda</dt><dd><?= e(rupiah($r['total_denda'])) ?></dd>
        <dt>Total pembayaran</dt><dd><strong><?= e(rupiah($r['total_pembayaran'])) ?></strong></dd>
    </dl>
</div>
<?php endif; ?>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
