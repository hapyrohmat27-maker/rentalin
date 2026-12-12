<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Riwayat Pengembalian';
$activeMenu = 'pengembalian';

$data = db()->query("SELECT p.id_penyewaan, p.kode_transaksi, p.jumlah, p.tanggal_rencana_kembali, p.total_biaya_sewa,
                            pw.nama_penyewa, a.nama_alat, pg.tanggal_kembali_aktual, pg.hari_terlambat, pg.total_denda, pg.total_pembayaran
                     FROM pengembalian pg
                     JOIN penyewaan p ON p.id_penyewaan = pg.id_penyewaan
                     JOIN penyewa pw ON pw.id_penyewa = p.id_penyewa
                     JOIN alat a ON a.id_alat = p.id_alat
                     ORDER BY pg.id_pengembalian DESC")->fetchAll();
require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head">
    <div><h1>Riwayat Pengembalian</h1><p>Seluruh alat yang sudah dikembalikan.</p></div>
    <a class="btn btn-light" href="<?= e(url('pages/pengembalian/index.php')) ?>"><?= icon('balik') ?> Penyewaan aktif</a>
</div>
<div class="card"><div class="table-wrap">
<table>
    <thead><tr><th>Kode</th><th>Penyewa</th><th>Alat</th><th>Rencana</th><th>Kembali</th><th class="num">Terlambat</th><th class="num">Biaya sewa</th><th class="num">Denda</th><th class="num">Total bayar</th><th></th></tr></thead>
    <tbody>
    <?php if (!$data): ?><tr><td colspan="10" class="kosong">Belum ada pengembalian.</td></tr><?php endif; ?>
    <?php foreach ($data as $r): ?>
        <tr>
            <td><?= e($r['kode_transaksi']) ?></td>
            <td><?= e($r['nama_penyewa']) ?></td>
            <td><?= e($r['nama_alat']) ?> &times; <?= e($r['jumlah']) ?></td>
            <td><?= e(tanggal_id($r['tanggal_rencana_kembali'])) ?></td>
            <td><?= e(tanggal_id($r['tanggal_kembali_aktual'])) ?></td>
            <td class="num"><?= e($r['hari_terlambat']) ?> hari</td>
            <td class="num"><?= e(rupiah($r['total_biaya_sewa'])) ?></td>
            <td class="num"><?= e(rupiah($r['total_denda'])) ?></td>
            <td class="num"><strong><?= e(rupiah($r['total_pembayaran'])) ?></strong></td>
            <td><a class="btn btn-light btn-sm" href="<?= e(url('pages/penyewaan/detail.php?id=' . $r['id_penyewaan'])) ?>">Detail</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div></div>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
