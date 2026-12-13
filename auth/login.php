<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$pageTitle = 'Login';
$username = '';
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

require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="card auth-card">
        <h1 class="page-title" style="margin-bottom: 0.25rem;">Masuk SIAKAD</h1>
        <p class="page-subtitle" style="margin-bottom: 1.25rem;">Gunakan akun admin, guru, atau siswa.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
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
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn w-full">Masuk</button>
        </form>

        <div class="auth-hint">
            <strong>Akun demo (setelah reset password demo):</strong><br>
            Admin: <code>admin01</code> &bull; Guru: <code>guru01</code> &bull; Siswa: <code>siswa2026001</code><br>
            Password: <code>password123</code>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
