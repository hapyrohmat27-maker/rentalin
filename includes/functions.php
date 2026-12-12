<?php
/** Escape output (proteksi XSS). */
function e($nilai): string
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function rupiah($angka): string
{
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function tanggal_id(?string $tgl): string
{
    if (!$tgl) return '-';
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tgl);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function tanggal_valid(string $tgl): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $tgl);
    return $d && $d->format('Y-m-d') === $tgl;
}

/** Selisih hari ($ke - $dari); negatif jika $ke lebih awal. */
function selisih_hari(string $dari, string $ke): int
{
    $d = (new DateTime($dari))->diff(new DateTime($ke));
    return $d->invert ? -$d->days : $d->days;
}

/* ---------- Notifikasi (flash message) ---------- */
function flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'][] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function flash_ambil(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verifikasi(): void
{
    $kirim = $_POST['csrf'] ?? '';
    if (!is_string($kirim) || !hash_equals(csrf_token(), $kirim)) {
        http_response_code(400);
        exit('Permintaan tidak valid (token keamanan salah). Muat ulang halaman lalu coba lagi.');
    }
}

function wajib_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode tidak diizinkan.');
    }
    csrf_verifikasi();
}

/* ---------- Konfigurasi ---------- */
function tarif_denda(): float
{
    $st = db()->prepare("SELECT nilai FROM konfigurasi WHERE kunci = 'tarif_denda_per_hari'");
    $st->execute();
    $n = $st->fetchColumn();
    return $n === false ? (float)DENDA_DEFAULT : (float)$n;
}

/* ---------- Ikon SVG (tanpa internet) ---------- */
function icon(string $nama, int $ukuran = 18): string
{
    static $p = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'alat'      => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'sewa'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
        'kembali'   => '<polyline points="9 10 4 15 9 20"/><path d="M20 4v7a4 4 0 0 1-4 4H4"/>',
        'riwayat'   => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'plus'      => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'edit'      => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'hapus'     => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
        'lihat'     => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'cari'      => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'menu'      => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'box'       => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>',
        'cek'       => '<polyline points="20 6 9 17 4 12"/>',
        'uang'      => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
        'aktif'     => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
        'balik'     => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
    ];
    $isi = $p[$nama] ?? '';
    return '<svg class="ikon" width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $isi . '</svg>';
}

/** Badge status penyewaan + pengembalian. */
function badge(string $teks, string $warna): string
{
    return '<span class="badge badge-' . e($warna) . '">' . e($teks) . '</span>';
}

/** Label status pengembalian sebuah baris transaksi. */
function status_pengembalian(array $r): string
{
    if ($r['status'] === 'selesai') {
        $tl = (int)($r['hari_terlambat'] ?? 0);
        return $tl > 0 ? badge("Dikembalikan, terlambat $tl hari", 'merah') : badge('Dikembalikan tepat waktu', 'hijau');
    }
    $tl = selisih_hari($r['tanggal_rencana_kembali'], date('Y-m-d'));
    return $tl > 0 ? badge("Belum kembali, lewat $tl hari", 'merah') : badge('Belum dikembalikan', 'kuning');
}

/* ---------- Teks (tanpa ketergantungan ekstensi mbstring) ---------- */
function panjang_teks(string $s): int
{
    return preg_match_all('/./su', $s);
}

function potong_teks(string $s, int $maks): string
{
    if (panjang_teks($s) <= $maks) return $s;
    preg_match_all('/./su', $s, $m);
    return implode('', array_slice($m[0], 0, $maks)) . '...';
}
