<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$pageTitle = 'Penyewaan Baru';
$activeMenu = 'penyewaan';
$pdo = db();

$in = [
    'id_alat' => (string)($_GET['id_alat'] ?? ''), 'nama_penyewa' => '', 'no_telepon' => '', 'jumlah' => '1',
    'tanggal_sewa' => date('Y-m-d'), 'tanggal_rencana_kembali' => date('Y-m-d', strtotime('+1 day')),
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifikasi();
    foreach ($in as $k => $_) $in[$k] = trim((string)($_POST[$k] ?? ''));

    if ($in['nama_penyewa'] === '' || panjang_teks($in['nama_penyewa']) > 100) $errors[] = 'Nama penyewa wajib diisi (maksimal 100 karakter).';
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $in['no_telepon'])) $errors[] = 'Nomor telepon tidak valid (8-20 digit, boleh memakai + dan -).';
    if (!ctype_digit($in['id_alat']) || (int)$in['id_alat'] < 1) $errors[] = 'Pilih alat yang akan disewa.';
    if (!ctype_digit($in['jumlah']) || (int)$in['jumlah'] < 1) $errors[] = 'Jumlah unit minimal 1.';
    $tglOk = tanggal_valid($in['tanggal_sewa']) && tanggal_valid($in['tanggal_rencana_kembali']);
    if (!$tglOk) {
        $errors[] = 'Tanggal sewa dan tanggal rencana kembali wajib diisi dengan benar.';
    } elseif ($in['tanggal_rencana_kembali'] <= $in['tanggal_sewa']) {
        $errors[] = 'Tanggal pengembalian harus setelah tanggal penyewaan (durasi minimal 1 hari).';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $st = $pdo->prepare('SELECT * FROM alat WHERE id_alat = ? FOR UPDATE');
            $st->execute([(int)$in['id_alat']]);
            $alat = $st->fetch();
            $jumlah = (int)$in['jumlah'];

            if (!$alat || $alat['status'] !== 'aktif') {
                $errors[] = 'Alat tidak ditemukan atau sedang nonaktif.';
            } elseif ((int)$alat['stok_tersedia'] < $jumlah) {
                $errors[] = 'Stok "' . $alat['nama_alat'] . '" tidak mencukupi. Tersedia saat ini: ' . $alat['stok_tersedia'] . ' unit.';
            } else {
                // Cek tabrakan periode: unit dari transaksi aktif yang periodenya beririsan
                $ov = $pdo->prepare("SELECT COALESCE(SUM(jumlah),0) FROM penyewaan
                                     WHERE id_alat = ? AND status = 'aktif' AND tanggal_sewa < ? AND tanggal_rencana_kembali > ?");
                $ov->execute([$alat['id_alat'], $in['tanggal_rencana_kembali'], $in['tanggal_sewa']]);
                $terpakai = (int)$ov->fetchColumn();
                $sisa = (int)$alat['stok_total'] - $terpakai;
                if ($sisa < $jumlah) {
                    $errors[] = 'Periode bertabrakan dengan penyewaan lain. Sisa stok pada periode tersebut: ' . max(0, $sisa) . ' unit.';
                }
            }

            if ($errors) {
                $pdo->rollBack();
            } else {
                $durasi = selisih_hari($in['tanggal_sewa'], $in['tanggal_rencana_kembali']);
                $total = (float)$alat['harga_sewa_per_hari'] * $durasi * $jumlah;

                $cari = $pdo->prepare('SELECT id_penyewa FROM penyewa WHERE nama_penyewa = ? AND no_telepon = ? LIMIT 1');
                $cari->execute([$in['nama_penyewa'], $in['no_telepon']]);
                $idPenyewa = $cari->fetchColumn();
                if (!$idPenyewa) {
                    $pdo->prepare('INSERT INTO penyewa (nama_penyewa, no_telepon) VALUES (?, ?)')->execute([$in['nama_penyewa'], $in['no_telepon']]);
                    $idPenyewa = $pdo->lastInsertId();
                }

                $prefix = 'TRX-' . date('Ymd') . '-';
                $cnt = $pdo->prepare('SELECT COUNT(*) FROM penyewaan WHERE kode_transaksi LIKE ?');
                $cnt->execute([$prefix . '%']);
                $kode = $prefix . sprintf('%03d', (int)$cnt->fetchColumn() + 1);

                $pdo->prepare('INSERT INTO penyewaan (kode_transaksi, id_alat, id_penyewa, jumlah, tanggal_sewa, tanggal_rencana_kembali, durasi_hari, harga_per_hari, total_biaya_sewa, status)
                               VALUES (?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$kode, $alat['id_alat'], $idPenyewa, $jumlah, $in['tanggal_sewa'], $in['tanggal_rencana_kembali'], $durasi, $alat['harga_sewa_per_hari'], $total, 'aktif']);
                $idBaru = (int)$pdo->lastInsertId();

                $pdo->prepare('UPDATE alat SET stok_tersedia = stok_tersedia - ? WHERE id_alat = ?')->execute([$jumlah, $alat['id_alat']]);
                $pdo->commit();

                flash('sukses', "Transaksi $kode berhasil disimpan. Total biaya sewa " . rupiah($total) . '.');
                redirect('pages/penyewaan/detail.php?id=' . $idBaru);
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log($ex->getMessage());
            $errors[] = 'Terjadi kesalahan saat menyimpan transaksi. Tidak ada data yang berubah.';
        }
    }
}

$daftarAlat = $pdo->query("SELECT a.*, k.nama_kategori FROM alat a JOIN kategori k ON k.id_kategori = a.id_kategori WHERE a.status = 'aktif' ORDER BY a.nama_alat")->fetchAll();
require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="page-head"><div><h1>Penyewaan Baru</h1><p>Biaya dan durasi dihitung otomatis.</p></div></div>
<?php if ($errors): ?>
    <div class="alert alert-gagal"><strong>Transaksi belum bisa disimpan:</strong>
        <ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<form method="post" class="card" id="formSewa" novalidate>
    <?= csrf_field() ?>
    <div class="form-grid">
        <div class="field full">
            <label for="id_alat">Alat</label>
            <select id="id_alat" name="id_alat" required>
                <option value="">-- Pilih alat --</option>
                <?php foreach ($daftarAlat as $a): $habis = (int)$a['stok_tersedia'] < 1; ?>
                    <option value="<?= e($a['id_alat']) ?>" data-harga="<?= e($a['harga_sewa_per_hari']) ?>" data-stok="<?= e($a['stok_tersedia']) ?>"
                        <?= $habis ? 'disabled' : '' ?> <?= $in['id_alat'] === (string)$a['id_alat'] ? 'selected' : '' ?>>
                        <?= e($a['nama_alat']) ?> (<?= e($a['nama_kategori']) ?>) &ndash; <?= e(rupiah($a['harga_sewa_per_hari'])) ?>/hari<?= $habis ? ' - stok habis' : ' - tersedia ' . e($a['stok_tersedia']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label for="nama_penyewa">Nama penyewa</label>
            <input type="text" id="nama_penyewa" name="nama_penyewa" maxlength="100" required value="<?= e($in['nama_penyewa']) ?>"></div>
        <div class="field"><label for="no_telepon">Nomor telepon</label>
            <input type="tel" id="no_telepon" name="no_telepon" maxlength="20" required placeholder="08xxxxxxxxxx" value="<?= e($in['no_telepon']) ?>"></div>
        <div class="field"><label for="jumlah">Jumlah unit</label>
            <input type="number" id="jumlah" name="jumlah" min="1" step="1" required value="<?= e($in['jumlah']) ?>"></div>
        <div class="field"></div>
        <div class="field"><label for="tanggal_sewa">Tanggal sewa</label>
            <input type="date" id="tanggal_sewa" name="tanggal_sewa" required value="<?= e($in['tanggal_sewa']) ?>"></div>
        <div class="field"><label for="tanggal_rencana_kembali">Tanggal rencana kembali</label>
            <input type="date" id="tanggal_rencana_kembali" name="tanggal_rencana_kembali" required value="<?= e($in['tanggal_rencana_kembali']) ?>"></div>
        <div class="field full">
            <div class="ringkasan">
                <div><span>Harga per hari</span><strong id="rHarga">-</strong></div>
                <div><span>Stok tersedia</span><strong id="rStok">-</strong></div>
                <div><span>Durasi</span><strong id="rDurasi">-</strong></div>
                <div class="total"><span>Total biaya sewa</span><strong id="rTotal">-</strong></div>
            </div>
        </div>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit"><?= icon('cek') ?> Simpan transaksi</button>
        <a class="btn btn-light" href="<?= e(url('pages/penyewaan/index.php')) ?>">Batal</a>
    </div>
</form>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
