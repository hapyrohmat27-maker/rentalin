<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Riwayat Transaksi';
$activeMenu = 'riwayat';

$q = trim($_GET['q'] ?? '');
$sql = "SELECT p.id_penyewaan, p.kode_transaksi, p.tanggal_sewa, p.tanggal_rencana_kembali, p.total_biaya_sewa, p.status,
               pw.nama_penyewa, a.nama_alat, pg.hari_terlambat, pg.total_pembayaran
        FROM penyewaan p
        JOIN penyewa pw ON pw.id_penyewa = p.id_penyewa
        JOIN alat a ON a.id_alat = p.id_alat
        LEFT JOIN pengembalian pg ON pg.id_penyewaan = p.id_penyewaan";
$par = [];
if ($q !== '') { $sql .= ' WHERE pw.nama_penyewa LIKE ?'; $par[] = '%' . $q . '%'; }
$sql .= ' ORDER BY p.id_penyewaan DESC';
$st = db()->prepare($sql);
$st->execute($par);
$data = $st->fetchAll();

require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head"><div><h1>Riwayat Transaksi</h1><p>Seluruh transaksi tersimpan permanen sebagai arsip.</p></div></div>
<div class="card">
    <form method="get" class="search" style="margin-bottom:1rem">
        <input type="search" name="q" placeholder="Cari nama penyewa" value="<?= e($q) ?>" aria-label="Cari nama penyewa">
        <button class="btn" type="submit"><?= icon('cari') ?> Cari</button>
        <?php if ($q !== ''): ?><a class="btn btn-light" href="<?= e(url('pages/riwayat/index.php')) ?>">Reset</a><?php endif; ?>
    </form>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Penyewa</th><th>Alat</th><th>Tgl sewa</th><th>Status penyewaan</th><th>Status pengembalian</th><th class="num">Total biaya</th><th></th></tr></thead>
        <tbody>
        <?php if (!$data): ?><tr><td colspan="8" class="kosong"><?= $q !== '' ? 'Tidak ada transaksi atas nama tersebut.' : 'Belum ada transaksi.' ?></td></tr><?php endif; ?>
        <?php foreach ($data as $r): $total = $r['status'] === 'selesai' ? $r['total_pembayaran'] : $r['total_biaya_sewa']; ?>
            <tr>
                <td><?= e($r['kode_transaksi']) ?></td>
                <td><?= e($r['nama_penyewa']) ?></td>
                <td><?= e($r['nama_alat']) ?></td>
                <td><?= e(tanggal_id($r['tanggal_sewa'])) ?></td>
                <td><?= $r['status'] === 'selesai' ? badge('Selesai', 'hijau') : badge('Aktif', 'biru') ?></td>
                <td><?= status_pengembalian($r) ?></td>
                <td class="num"><?= e(rupiah($total)) ?></td>
                <td><a class="btn btn-light btn-sm" href="<?= e(url('pages/riwayat/detail.php?id=' . $r['id_penyewaan'])) ?>"><?= icon('lihat', 15) ?> Detail</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
