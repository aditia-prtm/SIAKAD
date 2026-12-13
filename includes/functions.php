<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape string untuk mencegah XSS saat output ke HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Bangun URL relatif terhadap BASE_URL.
 */
function url(string $path = ''): string
{
    $cleanPath = ltrim($path, '/');
    if ($cleanPath === '') {
        return BASE_URL === '' ? '/' : BASE_URL . '/';
    }

    return BASE_URL . '/' . $cleanPath;
}

/**
 * Simpan flash message ke session.
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Ambil dan hapus flash message dari session.
 */
function getFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Redirect ke path internal dan hentikan eksekusi.
 */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Hitung predikat nilai akhir sesuai aturan Q13 pada DML_Progres3.sql.
 */
function hitungPredikat(float $nilaiAkhir): string
{
    if ($nilaiAkhir >= 85) {
        return 'A';
    }
    if ($nilaiAkhir >= 75) {
        return 'B';
    }
    if ($nilaiAkhir >= 65) {
        return 'C';
    }
    return 'D';
}

/**
 * Kembalikan class badge untuk status_siswa.
 */
function badgeStatusSiswa(string $status): string
{
    return match ($status) {
        'aktif'  => 'badge-success',
        'lulus'  => 'badge-info',
        'pindah' => 'badge-warning',
        'keluar' => 'badge-danger',
        default  => 'badge-secondary',
    };
}

/**
 * Cek apakah menu navigasi sedang aktif berdasarkan URI saat ini.
 */
function isActiveMenu(string $segment): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if ($segment === 'dashboard') {
        $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
        $dir = basename(dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        return ($script === 'index.php' && $dir !== 'siswa' && $dir !== 'guru' && $dir !== 'kelas' && $dir !== 'mapel' && $dir !== 'pengajaran' && $dir !== 'nilai' && $dir !== 'laporan')
            ? 'active'
            : '';
    }

    return str_contains($uri, '/modules/' . $segment . '/') ? 'active' : '';
}

/**
 * Ubah PDOException (constraint/duplicate/check) menjadi pesan ramah untuk user.
 */
function friendlyDbError(PDOException $e, string $default = 'Terjadi kesalahan pada database.'): string
{
    $mysqlCode = (int) ($e->errorInfo[1] ?? 0);

    return match ($mysqlCode) {
        1062 => 'Data duplikat: nilai unik (misalnya username, NIP, NIS, kode, atau kombinasi data) sudah terdaftar.',
        1451 => 'Data tidak dapat dihapus karena masih digunakan oleh data lain.',
        1452 => 'Referensi data induk tidak valid atau tidak ditemukan.',
        3819, 4025 => 'Data melanggar aturan validasi (CHECK constraint) database.',
        default => $default,
    };
}
