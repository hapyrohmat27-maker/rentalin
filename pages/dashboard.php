<?php
require_once dirname(__DIR__) . '/includes/init.php';
$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
$pdo = db();

$a = $pdo->query("SELECT COUNT(*) AS jenis, COALESCE(SUM(stok_total),0) AS total,
                         COALESCE(SUM(CASE WHEN status='aktif' THEN stok_tersedia ELSE 0 END),0) AS tersedia,
                         COALESCE(SUM(stok_total - stok_tersedia),0) AS disewa
                  FROM alat")->fetch();
$trx = (int)$pdo->query("SELECT COUNT(*) FROM penyewaan")->fetchColumn();
$pendapatan = (float)$pdo->query("SELECT COALESCE(SUM(total_pembayaran),0) FROM pengembalian")->fetchColumn();

$terbaru = $pdo->query("SELECT p.id_penyewaan, p.kode_transaksi, p.tanggal_sewa, p.tanggal_rencana_kembali, p.status,
                               p.total_biaya_sewa, pw.nama_penyewa, a.nama_alat, pg.hari_terlambat
                        FROM penyewaan p
                        JOIN penyewa pw ON pw.id_penyewa = p.id_penyewa
                        JOIN alat a ON a.id_alat = p.id_alat
                        LEFT JOIN pengembalian pg ON pg.id_penyewaan = p.id_penyewaan
                        ORDER BY p.id_penyewaan DESC LIMIT 5")->fetchAll();

require dirname(__DIR__) . '/includes/header.php';
?>
<div class="page-head">
    <div><h1>Dashboard</h1><p>Ringkasan penyewaan alat hari ini.</p></div>
    <a class="btn" href="<?= e(url('pages/penyewaan/tambah.php')) ?>"><?= icon('plus') ?> Penyewaan baru</a>
</div>

<div class="stats">
    <div class="stat"><div class="stat-ico"><?= icon('box', 22) ?></div><div><div class="stat-val"><?= e($a['total']) ?></div><div class="stat-label">Total alat (<?= e($a['jenis']) ?> jenis)</div></div></div>
    <div class="stat"><div class="stat-ico"><?= icon('cek', 22) ?></div><div><div class="stat-val"><?= e($a['tersedia']) ?></div><div class="stat-label">Alat tersedia</div></div></div>
    <div class="stat"><div class="stat-ico"><?= icon('aktif', 22) ?></div><div><div class="stat-val"><?= e($a['disewa']) ?></div><div class="stat-label">Alat sedang disewa</div></div></div>
    <div class="stat"><div class="stat-ico"><?= icon('sewa', 22) ?></div><div><div class="stat-val"><?= e($trx) ?></div><div class="stat-label">Total transaksi</div></div></div>
    <div class="stat navy"><div class="stat-ico"><?= icon('uang', 22) ?></div><div><div class="stat-val"><?= e(rupiah($pendapatan)) ?></div><div class="stat-label">Pendapatan (transaksi selesai)</div></div></div>
</div>

<div class="card">
    <h2 class="card-title">Transaksi terbaru</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Penyewa</th><th>Alat</th><th>Tanggal sewa</th><th>Status</th><th class="num">Biaya sewa</th><th></th></tr></thead>
        <tbody>
        <?php if (!$terbaru): ?>
            <tr><td colspan="7" class="kosong">Belum ada transaksi. <a href="<?= e(url('pages/penyewaan/tambah.php')) ?>">Buat penyewaan pertama</a>.</td></tr>
        <?php endif; ?>
        <?php foreach ($terbaru as $r): ?>
            <tr>
                <td><?= e($r['kode_transaksi']) ?></td>
                <td><?= e($r['nama_penyewa']) ?></td>
                <td><?= e($r['nama_alat']) ?></td>
                <td><?= e(tanggal_id($r['tanggal_sewa'])) ?></td>
                <td><?= status_pengembalian($r) ?></td>
                <td class="num"><?= e(rupiah($r['total_biaya_sewa'])) ?></td>
                <td><a class="btn btn-light btn-sm" href="<?= e(url('pages/penyewaan/detail.php?id=' . $r['id_penyewaan'])) ?>">Detail</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
