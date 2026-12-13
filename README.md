# RENTALIN – Sistem Informasi Manajemen Penyewaan Alat

Aplikasi web penyewaan alat berbasis **PHP Native + MySQL (MariaDB)**.
Tugas praktikum Manajemen Konfigurasi dan Version Control (Studi Kasus 21).

## Fitur
- **Dashboard**: total alat, alat tersedia, alat disewa, total transaksi, pendapatan, transaksi terbaru.
- **Data Alat**: tambah, edit, hapus, cari, kategori (bisa buat kategori baru), stok, harga, status.
- **Penyewaan**: pilih alat, data penyewa, durasi dan total biaya otomatis, validasi tanggal dan stok, stok berkurang otomatis.
- **Pengembalian**: daftar penyewaan aktif, hitung keterlambatan, denda, dan total pembayaran, stok kembali otomatis, tarif denda dapat diatur.
- **Riwayat**: seluruh transaksi, cari berdasarkan nama penyewa, halaman detail.

## Cara Menjalankan (XAMPP)
1. Salin folder `rentalin` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, lalu **Start** Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, tab **Import**, pilih `database/rental_alat.sql`, klik **Import**.
4. Pastikan ada `config/database.php`. Jika belum, salin dari `config/database.example.php` dan isi kredensial.
   (XAMPP default: user `root`, password kosong.)
5. Buka `http://localhost/rentalin/`.

Jika nama folder bukan `rentalin`, ubah `BASE_URL` di `config/app.php`.

## Konfigurasi Development / Testing / Production
Lingkungan dipilih lewat environment variable `RENTALIN_ENV` (default: `development`).

| Lingkungan | Database | Perilaku error |
|---|---|---|
| development | `rental_alat` (root, tanpa password) | error ditampilkan |
| testing | `rental_alat_test` (buat dengan mengimpor SQL yang namanya diganti) | error ditampilkan |
| production | dari env `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | error disembunyikan, dicatat ke log |

Contoh mengaktifkan mode testing di Apache (`.htaccess` di folder `rentalin`):
```
SetEnv RENTALIN_ENV testing
```
Password asli **tidak pernah** ditulis di repository. `config/database.php` ada di `.gitignore`, hanya `config/database.example.php` yang di-commit.

### Hasil uji konfigurasi (12 Des 2026)

| Mode | Cara mengaktifkan | Hasil yang teramati di dashboard |
|---|---|---|
| development | tanpa `RENTALIN_ENV` | 29 alat (7 jenis), 2 transaksi, pendapatan Rp 420.000 (database `rental_alat`) |
| testing | `SetEnv RENTALIN_ENV testing` | 28 alat (6 jenis), 0 transaksi, pendapatan Rp 0 (database `rental_alat_test`) |
| production | `SetEnv RENTALIN_ENV production` | "Koneksi database gagal" tanpa detail error, karena `DB_USER` dan `DB_PASS` belum diatur |

Catatan: `rental_alat_test` dibuat dengan mengimpor `database/rental_alat.sql` setelah baris `CREATE DATABASE`, `CHARACTER SET`, `COLLATE`, dan `USE` dibuang. Impor langsung ke `rental_alat_test` akan berpindah ke database `rental_alat` karena adanya baris `USE`.

## Struktur Proyek
```
rentalin/
├── assets/ (css, js, images)
├── config/ (app.php, database.example.php, database.php*)
├── includes/ (init, functions, header, sidebar, navbar, footer)
├── pages/
│   ├── dashboard.php
│   ├── alat/          -> branch feature-alat
│   ├── penyewaan/     -> branch feature-penyewaan
│   ├── pengembalian/  -> branch feature-pengembalian
│   └── riwayat/
├── database/rental_alat.sql
├── docs/PENGUJIAN.md
├── index.php
└── .gitignore
```
\* tidak ikut di-commit.

## Aturan Perhitungan
- Biaya sewa = harga per hari × durasi × jumlah unit
- Denda = tarif denda per hari × hari terlambat
- Total pembayaran = biaya sewa + denda

## Keamanan
Prepared statements (PDO), `htmlspecialchars` pada semua output, token CSRF pada semua form POST, dan transaksi database (`BEGIN/COMMIT/ROLLBACK` dengan `SELECT ... FOR UPDATE`) pada perubahan stok.

## Catatan Perilaku Stok
Stok berkurang saat transaksi disimpan dan bertambah saat alat dikembalikan. Karena itu alat yang
seluruh unitnya sedang disewa tidak dapat dipesan lagi, termasuk untuk tanggal di masa depan,
sampai ada yang dikembalikan.

## Alur Git yang Disarankan
`main` -> `develop` -> `feature-alat`, `feature-penyewaan`, `feature-pengembalian`.
Setiap modul berada di folder terpisah sehingga mudah dikerjakan per branch.
