<?php
/**
 * Konfigurasi umum aplikasi (aman di-commit, tanpa kredensial).
 *
 * Lingkungan dipilih lewat environment variable RENTALIN_ENV:
 *   development (default) | testing | production
 */
define('APP_NAME', 'RENTALIN');
define('APP_TAGLINE', 'Sistem Informasi Manajemen Penyewaan Alat');
define('APP_ENV', getenv('RENTALIN_ENV') ?: 'development');

// Folder aplikasi di htdocs. Ubah jika nama folder berbeda.
define('BASE_URL', '/rentalin');

// Tarif denda cadangan bila tabel konfigurasi kosong (Rp per hari).
define('DENDA_DEFAULT', 20000);

date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL);

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '1');
}
