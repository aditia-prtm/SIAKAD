<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Tambah Guru';

$nip = '';
$namaGuru = '';
$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip      = trim((string) ($_POST['nip'] ?? ''));
    $namaGuru = trim((string) ($_POST['nama_guru'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($nip === '' || $namaGuru === '' || $username === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($nip) > 20 || strlen($namaGuru) > 100 || strlen($username) > 50) {
        $error = 'Panjang input melebihi batas kolom.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        try {
            $pdo->beginTransaction();

            $stmtUser = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
            $stmtUser->execute([$username, password_hash($password, PASSWORD_DEFAULT), 'guru']);
            $idUser = (int) $pdo->lastInsertId();

            $stmtGuru = $pdo->prepare('INSERT INTO guru (id_user, nip, nama_guru) VALUES (?, ?, ?)');
            $stmtGuru->execute([$idUser, $nip, $namaGuru]);

            $pdo->commit();
            setFlash('success', 'Data guru dan akun login berhasil ditambahkan.');
            redirect('modules/guru/index.php');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = friendlyDbError($e, 'Gagal menambahkan data guru.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Guru</h1>
        <p class="page-subtitle">Membuat akun login guru sekaligus profil guru.</p>
    </div>
    <a href="<?= e(url('modules/guru/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="nip" class="form-label">NIP</label>
            <input type="text" id="nip" name="nip" class="form-control" maxlength="20" value="<?= e($nip) ?>" required>
        </div>

        <div class="form-group">
            <label for="nama_guru" class="form-label">Nama Lengkap &amp; Gelar</label>
            <input type="text" id="nama_guru" name="nama_guru" class="form-control" maxlength="100" value="<?= e($namaGuru) ?>" required>
        </div>

        <div class="form-group">
            <label for="username" class="form-label">Username Login</label>
            <input type="text" id="username" name="username" class="form-control" maxlength="50" value="<?= e($username) ?>" required>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password Awal</label>
            <input type="password" id="password" name="password" class="form-control" minlength="6" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Guru</button>
            <a href="<?= e(url('modules/guru/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
