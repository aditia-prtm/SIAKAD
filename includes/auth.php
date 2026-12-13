<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Ambil data user yang sedang login dari session.
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Cek apakah user sudah login.
 */
function isLoggedIn(): bool
{
    return currentUser() !== null;
}

/**
 * Cek apakah role user saat ini termasuk dalam daftar role yang diizinkan.
 */
function hasRole(string|array $roles): bool
{
    $user = currentUser();
    if ($user === null) {
        return false;
    }

    $allowed = is_array($roles) ? $roles : [$roles];
    return in_array($user['role'] ?? '', $allowed, true);
}

/**
 * Wajib login untuk mengakses halaman.
 */
function requireLogin(): array
{
    $user = currentUser();
    if ($user === null) {
        setFlash('warning', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        redirect('auth/login.php');
    }

    return $user;
}

/**
 * Wajib memiliki salah satu role tertentu.
 */
function requireRole(string|array $roles): array
{
    $user = requireLogin();
    if (!hasRole($roles)) {
        setFlash('danger', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        redirect('index.php');
    }

    return $user;
}

/**
 * Ambil detail profil sesuai role user (admin, guru, atau siswa).
 */
function fetchUserProfile(PDO $pdo, int $idUser, string $role): ?array
{
    return match ($role) {
        'admin' => (function () use ($pdo, $idUser): ?array {
            $stmt = $pdo->prepare('SELECT id_admin AS profile_id, nama_admin AS display_name FROM admin WHERE id_user = ? LIMIT 1');
            $stmt->execute([$idUser]);
            return $stmt->fetch() ?: null;
        })(),
        'guru' => (function () use ($pdo, $idUser): ?array {
            $stmt = $pdo->prepare('SELECT id_guru AS profile_id, nip, nama_guru AS display_name FROM guru WHERE id_user = ? LIMIT 1');
            $stmt->execute([$idUser]);
            return $stmt->fetch() ?: null;
        })(),
        'siswa' => (function () use ($pdo, $idUser): ?array {
            $stmt = $pdo->prepare('
                SELECT s.id_siswa AS profile_id, s.nis, s.nama_siswa AS display_name,
                       s.id_kelas, s.status_siswa, k.nama_kelas
                FROM siswa s
                JOIN kelas k ON k.id_kelas = s.id_kelas
                WHERE s.id_user = ?
                LIMIT 1
            ');
            $stmt->execute([$idUser]);
            return $stmt->fetch() ?: null;
        })(),
        default => null,
    };
}
