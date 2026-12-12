<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Pengembalian';
$activeMenu = 'pengembalian';

$data = db()->query("SELECT p.id_penyewaan, p.kode_transaksi, p.jumlah, p.tanggal_sewa, p.tanggal_rencana_kembali, p.total_biaya_sewa, p.status,
                            pw.nama_penyewa, a.nama_alat
                     FROM penyewaan p
                     JOIN penyewa pw ON pw.id_penyewa = p.id_penyewa
                     JOIN alat a ON a.id_alat = p.id_alat
                     WHERE p.status = 'aktif'
                     ORDER BY p.tanggal_rencana_kembali ASC")->fetchAll();
$tarif = tarif_denda();

require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head">
    <div><h1>Pengembalian Alat</h1><p>Penyewaan yang masih aktif dan belum dikembalikan.</p></div>
    <a class="btn btn-light" href="<?= e(url('pages/pengembalian/riwayat.php')) ?>"><?= icon('riwayat') ?> Riwayat pengembalian</a>
</div>

<div class="card">
    <h2 class="card-title">Tarif denda keterlambatan</h2>
    <form method="post" action="<?= e(url('pages/pengembalian/tarif.php')) ?>" class="search">
        <?= csrf_field() ?>
        <input type="number" name="tarif" min="0" step="500" required value="<?= e((int)$tarif) ?>" aria-label="Tarif denda per hari">
        <button class="btn" type="submit">Simpan tarif</button>
    </form>
    <p class="hint" style="margin-bottom:0">Rupiah per hari keterlambatan. Perubahan hanya berlaku untuk pengembalian berikutnya.</p>
</div>

<div class="card"><div class="table-wrap">
<table>
    <thead><tr><th>Kode</th><th>Penyewa</th><th>Alat</th><th class="num">Jml</th><th>Rencana kembali</th><th>Status</th><th class="num">Biaya sewa</th><th></th></tr></thead>
    <tbody>
    <?php if (!$data): ?><tr><td colspan="8" class="kosong">Tidak ada penyewaan aktif. Semua alat sudah kembali.</td></tr><?php endif; ?>
    <?php foreach ($data as $r): ?>
        <tr>
            <td><?= e($r['kode_transaksi']) ?></td>
            <td><?= e($r['nama_penyewa']) ?></td>
            <td><?= e($r['nama_alat']) ?></td>
            <td class="num"><?= e($r['jumlah']) ?></td>
            <td><?= e(tanggal_id($r['tanggal_rencana_kembali'])) ?></td>
            <td><?= status_pengembalian($r) ?></td>
            <td class="num"><?= e(rupiah($r['total_biaya_sewa'])) ?></td>
            <td><a class="btn btn-sm" href="<?= e(url('pages/pengembalian/proses.php?id=' . $r['id_penyewaan'])) ?>">Proses</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div></div>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
