<?php
/**
 * CONTOH konfigurasi database.
 * Salin file ini menjadi config/database.php lalu isi kredensial Anda.
 * File config/database.php TIDAK boleh di-commit (sudah ada di .gitignore).
 */

function db_config(): array
{
    $semua = [
        'development' => [
            'host' => 'localhost',
            'name' => 'rental_alat',
            'user' => 'root',
            'pass' => '',            // XAMPP default: kosong
        ],
        'testing' => [
            'host' => 'localhost',
            'name' => 'rental_alat_test',
            'user' => 'root',
            'pass' => '',
        ],
        'production' => [
            // Production memakai environment variable, bukan password di file.
            'host' => getenv('DB_HOST') ?: 'localhost',
            'name' => getenv('DB_NAME') ?: 'rental_alat',
            'user' => getenv('DB_USER') ?: '',
            'pass' => getenv('DB_PASS') ?: '',
        ],
    ];
    return $semua[APP_ENV] ?? $semua['development'];
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = db_config();
        try {
            $pdo = new PDO(
                "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",
                $c['user'],
                $c['pass'],
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            error_log('Koneksi DB gagal: ' . $e->getMessage());
            $pesan = APP_ENV === 'production' ? '' : ' Detail: ' . htmlspecialchars($e->getMessage());
            exit('Koneksi database gagal. Pastikan MySQL di XAMPP aktif dan database rental_alat sudah di-import.' . $pesan);
        }
    }
    return $pdo;
}
