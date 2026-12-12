<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Penyewaan';
$activeMenu = 'penyewaan';

$data = db()->query("SELECT p.id_penyewaan, p.kode_transaksi, p.jumlah, p.tanggal_sewa, p.tanggal_rencana_kembali, p.durasi_hari,
                            p.total_biaya_sewa, p.status, pw.nama_penyewa, a.nama_alat, pg.hari_terlambat
                     FROM penyewaan p
                     JOIN penyewa pw ON pw.id_penyewa = p.id_penyewa
                     JOIN alat a ON a.id_alat = p.id_alat
                     LEFT JOIN pengembalian pg ON pg.id_penyewaan = p.id_penyewaan
                     ORDER BY p.id_penyewaan DESC")->fetchAll();

require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head">
    <div><h1>Transaksi Penyewaan</h1><p>Daftar seluruh transaksi penyewaan alat.</p></div>
    <a class="btn" href="<?= e(url('pages/penyewaan/tambah.php')) ?>"><?= icon('plus') ?> Penyewaan baru</a>
</div>
<div class="card"><div class="table-wrap">
<table>
    <thead><tr><th>Kode</th><th>Penyewa</th><th>Alat</th><th class="num">Jml</th><th>Periode</th><th class="num">Durasi</th><th class="num">Biaya sewa</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php if (!$data): ?><tr><td colspan="9" class="kosong">Belum ada transaksi penyewaan.</td></tr><?php endif; ?>
    <?php foreach ($data as $r): ?>
        <tr>
            <td><?= e($r['kode_transaksi']) ?></td>
            <td><?= e($r['nama_penyewa']) ?></td>
            <td><?= e($r['nama_alat']) ?></td>
            <td class="num"><?= e($r['jumlah']) ?></td>
            <td><?= e(tanggal_id($r['tanggal_sewa'])) ?> &ndash; <?= e(tanggal_id($r['tanggal_rencana_kembali'])) ?></td>
            <td class="num"><?= e($r['durasi_hari']) ?> hari</td>
            <td class="num"><?= e(rupiah($r['total_biaya_sewa'])) ?></td>
            <td><?= status_pengembalian($r) ?></td>
            <td><a class="btn btn-light btn-sm" href="<?= e(url('pages/penyewaan/detail.php?id=' . $r['id_penyewaan'])) ?>"><?= icon('lihat', 15) ?> Detail</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div></div>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
