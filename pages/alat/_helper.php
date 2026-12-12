<?php
/** Fungsi bersama modul alat. */

function alat_input(array $post): array
{
    return [
        'nama_alat'           => trim((string)($post['nama_alat'] ?? '')),
        'id_kategori'         => trim((string)($post['id_kategori'] ?? '')),
        'kategori_baru'       => trim((string)($post['kategori_baru'] ?? '')),
        'deskripsi'           => trim((string)($post['deskripsi'] ?? '')),
        'stok_total'          => trim((string)($post['stok_total'] ?? '')),
        'harga_sewa_per_hari' => trim((string)($post['harga_sewa_per_hari'] ?? '')),
        'status'              => (string)($post['status'] ?? 'aktif'),
    ];
}

function alat_validasi(array $in): array
{
    $err = [];
    if ($in['nama_alat'] === '' || panjang_teks($in['nama_alat']) > 100) {
        $err[] = 'Nama alat wajib diisi (maksimal 100 karakter).';
    }
    if ($in['kategori_baru'] !== '') {
        if (panjang_teks($in['kategori_baru']) > 50) $err[] = 'Nama kategori baru maksimal 50 karakter.';
    } else {
        $st = db()->prepare('SELECT COUNT(*) FROM kategori WHERE id_kategori = ?');
        $st->execute([(int)$in['id_kategori']]);
        if (!$st->fetchColumn()) $err[] = 'Pilih kategori atau isi kategori baru.';
    }
    if (!ctype_digit($in['stok_total'])) {
        $err[] = 'Jumlah stok harus berupa bilangan bulat 0 atau lebih.';
    }
    if (!is_numeric($in['harga_sewa_per_hari']) || (float)$in['harga_sewa_per_hari'] < 0) {
        $err[] = 'Harga sewa per hari harus berupa angka 0 atau lebih.';
    }
    if (!in_array($in['status'], ['aktif', 'nonaktif'], true)) {
        $err[] = 'Status tidak valid.';
    }
    return $err;
}

/** Ambil id kategori; buat baru jika diisi lewat kategori_baru. */
function alat_id_kategori(PDO $pdo, array $in): int
{
    if ($in['kategori_baru'] === '') return (int)$in['id_kategori'];
    $st = $pdo->prepare('SELECT id_kategori FROM kategori WHERE nama_kategori = ?');
    $st->execute([$in['kategori_baru']]);
    $id = $st->fetchColumn();
    if ($id) return (int)$id;
    $pdo->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)')->execute([$in['kategori_baru']]);
    return (int)$pdo->lastInsertId();
}

function daftar_kategori(): array
{
    return db()->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();
}
