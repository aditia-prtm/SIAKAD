<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$pageTitle = 'Masuk';
$username = '';
$password = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id_user, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $profile = fetchUserProfile($pdo, (int) $user['id_user'], $user['role']);
            if ($profile === null) {
                $error = 'Profil akun tidak ditemukan. Hubungi administrator.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id_user'      => (int) $user['id_user'],
                    'username'     => $user['username'],
                    'role'         => $user['role'],
                    'profile_id'   => (int) $profile['profile_id'],
                    'display_name' => $profile['display_name'],
                    'id_kelas'     => isset($profile['id_kelas']) ? (int) $profile['id_kelas'] : null,
                    'nama_kelas'   => $profile['nama_kelas'] ?? null,
                ];

                setFlash('success', 'Selamat datang, ' . $profile['display_name'] . '.');
                redirect('index.php');
            }
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> &mdash; <?= e(APP_NAME) ?> <?= e(SCHOOL_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=<?= filemtime(dirname(__DIR__) . '/assets/css/style.css') ?>">
</head>
<body>
<main class="login-page">
    <section class="login-hero" aria-label="Foto Sekolah">
        <img
            src="<?= e(url('assets/img/HARVARD.webp')) ?>"
            alt="Foto gedung <?= e(SCHOOL_NAME) ?>"
            class="login-hero-img"
        >
    </section>

    <section class="login-panel" aria-label="Form Masuk">
        <div class="login-box">
            <div class="login-brand">
                <span class="login-brand-tag">SIAKAD</span>
                <span><?= e(SCHOOL_NAME) ?></span>
            </div>
            <h1 class="login-title">Masuk ke <?= e(SCHOOL_NAME) ?></h1>

            <?php if ($flash !== null): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="username" class="form-label">Username *</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        value="<?= e($username) ?>"
                        placeholder="Contoh: admin01 / guru01 / siswa2026001"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password *</label>
                    <div class="password-field">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            value="<?= e($password) ?>"
                            placeholder="Masukkan password"
                            required
                        >
                        <button
                            type="button"
                            class="password-toggle"
                            data-toggle-password="password"
                            aria-label="Tampilkan atau sembunyikan password"
                            aria-pressed="false"
                        >
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <span>Masuk</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </button>
            </form>

            <div class="auth-hint">
                <strong>Akun demo:</strong><br>
                Admin: <code>admin01</code> &bull; Guru: <code>guru01</code> &bull; Siswa: <code>siswa2026001</code><br>
                Password: <code>password123</code>
            </div>
        </div>
    </section>
</main>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
