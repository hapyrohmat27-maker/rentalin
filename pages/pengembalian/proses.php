<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Proses Pengembalian';
$activeMenu = 'pengembalian';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare("SELECT p.*, pw.nama_penyewa, a.nama_alat FROM penyewaan p
                     JOIN penyewa pw ON pw.id_penyewa = p.id_penyewa
                     JOIN alat a ON a.id_alat = p.id_alat WHERE p.id_penyewaan = ?");
$st->execute([$id]);
$r = $st->fetch();
if (!$r) { flash('gagal', 'Transaksi tidak ditemukan.'); redirect('pages/pengembalian/index.php'); }
if ($r['status'] !== 'aktif') { flash('gagal', 'Transaksi ini sudah selesai dikembalikan.'); redirect('pages/pengembalian/index.php'); }

$tarif = tarif_denda();
$tglAktual = date('Y-m-d');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifikasi();
    $tglAktual = trim((string)($_POST['tanggal_kembali_aktual'] ?? ''));
    if (!tanggal_valid($tglAktual)) {
        $errors[] = 'Tanggal pengembalian aktual tidak valid.';
    } elseif ($tglAktual < $r['tanggal_sewa']) {
        $errors[] = 'Tanggal pengembalian tidak boleh sebelum tanggal sewa (' . tanggal_id($r['tanggal_sewa']) . ').';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $lock = $pdo->prepare('SELECT * FROM penyewaan WHERE id_penyewaan = ? FOR UPDATE');
            $lock->execute([$id]);
            $p = $lock->fetch();
            if (!$p || $p['status'] !== 'aktif') {
                $pdo->rollBack();
                flash('gagal', 'Transaksi sudah diproses sebelumnya.');
                redirect('pages/pengembalian/index.php');
            }
            $tarif = tarif_denda();
            $terlambat = max(0, selisih_hari($p['tanggal_rencana_kembali'], $tglAktual));
            $denda = $tarif * $terlambat;
            $total = (float)$p['total_biaya_sewa'] + $denda;

            $pdo->prepare('INSERT INTO pengembalian (id_penyewaan, tanggal_kembali_aktual, hari_terlambat, tarif_denda_per_hari, total_denda, total_pembayaran)
                           VALUES (?,?,?,?,?,?)')->execute([$id, $tglAktual, $terlambat, $tarif, $denda, $total]);
            $pdo->prepare("UPDATE penyewaan SET status = 'selesai' WHERE id_penyewaan = ?")->execute([$id]);
            $pdo->prepare('UPDATE alat SET stok_tersedia = LEAST(stok_total, stok_tersedia + ?) WHERE id_alat = ?')->execute([$p['jumlah'], $p['id_alat']]);
            $pdo->commit();

            flash('sukses', 'Pengembalian ' . $p['kode_transaksi'] . ' berhasil. Terlambat ' . $terlambat . ' hari, denda ' . rupiah($denda) . ', total pembayaran ' . rupiah($total) . '.');
            redirect('pages/pengembalian/riwayat.php');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log($ex->getMessage());
            $errors[] = 'Terjadi kesalahan saat memproses pengembalian. Tidak ada data yang berubah.';
        }
    }
}
require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head"><div><h1>Proses Pengembalian</h1><p><?= e($r['kode_transaksi']) ?> &ndash; <?= e($r['nama_penyewa']) ?></p></div></div>
<?php if ($errors): ?>
    <div class="alert alert-gagal"><ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="card">
    <h2 class="card-title">Data penyewaan</h2>
    <dl class="detail">
        <dt>Alat</dt><dd><?= e($r['nama_alat']) ?> &times; <?= e($r['jumlah']) ?> unit</dd>
        <dt>Periode</dt><dd><?= e(tanggal_id($r['tanggal_sewa'])) ?> &ndash; <?= e(tanggal_id($r['tanggal_rencana_kembali'])) ?> (<?= e($r['durasi_hari']) ?> hari)</dd>
        <dt>Biaya sewa</dt><dd><?= e(rupiah($r['total_biaya_sewa'])) ?></dd>
        <dt>Tarif denda per hari</dt><dd><?= e(rupiah($tarif)) ?></dd>
    </dl>
</div>
<form method="post" class="card" id="formKembali" data-rencana="<?= e($r['tanggal_rencana_kembali']) ?>" data-biaya="<?= e((float)$r['total_biaya_sewa']) ?>" data-tarif="<?= e((float)$tarif) ?>">
    <?= csrf_field() ?>
    <div class="form-grid">
        <div class="field">
            <label for="tgl">Tanggal pengembalian aktual</label>
            <input type="date" id="tgl" name="tanggal_kembali_aktual" min="<?= e($r['tanggal_sewa']) ?>" required value="<?= e($tglAktual) ?>">
        </div>
        <div class="field"></div>
        <div class="field full">
            <div class="ringkasan">
                <div><span>Keterlambatan</span><strong id="kTerlambat">0 hari</strong></div>
                <div><span>Denda</span><strong id="kDenda">Rp 0</strong></div>
                <div class="total"><span>Total pembayaran</span><strong id="kTotal">Rp 0</strong></div>
            </div>
        </div>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit"><?= icon('cek') ?> Konfirmasi pengembalian</button>
        <a class="btn btn-light" href="<?= e(url('pages/pengembalian/index.php')) ?>">Batal</a>
    </div>
</form>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
