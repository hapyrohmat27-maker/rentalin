<?php /** Variabel: $in, $errors, $kategori, $judulTombol */ ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-gagal"><strong>Data belum bisa disimpan:</strong>
        <ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<form method="post" class="card" novalidate>
    <?= csrf_field() ?>
    <div class="form-grid">
        <div class="field full">
            <label for="nama_alat">Nama alat</label>
            <input type="text" id="nama_alat" name="nama_alat" maxlength="100" required value="<?= e($in['nama_alat']) ?>">
        </div>
        <div class="field">
            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori">
                <option value="">-- Pilih kategori --</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= e($k['id_kategori']) ?>" <?= (string)$in['id_kategori'] === (string)$k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="kategori_baru">Atau kategori baru</label>
            <input type="text" id="kategori_baru" name="kategori_baru" maxlength="50" value="<?= e($in['kategori_baru']) ?>">
            <span class="hint">Jika diisi, kategori pilihan di samping diabaikan.</span>
        </div>
        <div class="field">
            <label for="stok_total">Jumlah stok (total unit)</label>
            <input type="number" id="stok_total" name="stok_total" min="0" step="1" required value="<?= e($in['stok_total']) ?>">
        </div>
        <div class="field">
            <label for="harga_sewa_per_hari">Harga sewa per hari (Rp)</label>
            <input type="number" id="harga_sewa_per_hari" name="harga_sewa_per_hari" min="0" step="500" required value="<?= e($in['harga_sewa_per_hari']) ?>">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?= $in['status'] === 'aktif' ? 'selected' : '' ?>>Aktif (boleh disewakan)</option>
                <option value="nonaktif" <?= $in['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="field full">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi"><?= e($in['deskripsi']) ?></textarea>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn"><?= icon('cek') ?> <?= e($judulTombol) ?></button>
        <a class="btn btn-light" href="<?= e(url('pages/alat/index.php')) ?>">Batal</a>
    </div>
</form>
