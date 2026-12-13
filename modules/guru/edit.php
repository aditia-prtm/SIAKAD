<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Edit Guru';

$idGuru = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT g.id_guru, g.id_user, g.nip, g.nama_guru, u.username
    FROM guru g
    JOIN users u ON u.id_user = g.id_user
    WHERE g.id_guru = ?
    LIMIT 1
');
$stmt->execute([$idGuru]);
$guru = $stmt->fetch();

if (!$guru) {
    setFlash('danger', 'Data guru tidak ditemukan.');
    redirect('modules/guru/index.php');
}

$nip      = $guru['nip'];
$namaGuru = $guru['nama_guru'];
$username = $guru['username'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip      = trim((string) ($_POST['nip'] ?? ''));
    $namaGuru = trim((string) ($_POST['nama_guru'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $newPass  = (string) ($_POST['password'] ?? '');

    if ($nip === '' || $namaGuru === '' || $username === '') {
        $error = 'NIP, nama guru, dan username wajib diisi.';
    } elseif ($newPass !== '' && strlen($newPass) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } else {
        try {
            $pdo->beginTransaction();

            $stmtGuru = $pdo->prepare('UPDATE guru SET nip = ?, nama_guru = ? WHERE id_guru = ?');
            $stmtGuru->execute([$nip, $namaGuru, $idGuru]);

            if ($newPass !== '') {
                $stmtUser = $pdo->prepare('UPDATE users SET username = ?, password_hash = ? WHERE id_user = ?');
                $stmtUser->execute([$username, password_hash($newPass, PASSWORD_DEFAULT), $guru['id_user']]);
            } else {
                $stmtUser = $pdo->prepare('UPDATE users SET username = ? WHERE id_user = ?');
                $stmtUser->execute([$username, $guru['id_user']]);
            }

            $pdo->commit();
            setFlash('success', 'Data guru berhasil diperbarui.');
            redirect('modules/guru/index.php');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = friendlyDbError($e, 'Gagal memperbarui data guru.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Guru</h1>
        <p class="page-subtitle">Perbarui profil guru dan akun login.</p>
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
            <label for="password" class="form-label">Password Baru (opsional)</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="<?= e(url('modules/guru/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
