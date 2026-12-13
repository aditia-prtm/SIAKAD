<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Edit Siswa';

$idSiswa = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT s.id_siswa, s.id_user, s.nis, s.nama_siswa, s.id_kelas, s.tahun_masuk, s.status_siswa, u.username
    FROM siswa s
    JOIN users u ON u.id_user = s.id_user
    WHERE s.id_siswa = ?
    LIMIT 1
');
$stmt->execute([$idSiswa]);
$siswa = $stmt->fetch();

if (!$siswa) {
    setFlash('danger', 'Data siswa tidak ditemukan.');
    redirect('modules/siswa/index.php');
}

$kelasList = $pdo->query('SELECT id_kelas, nama_kelas, tahun_ajaran FROM kelas ORDER BY tahun_ajaran DESC, nama_kelas')->fetchAll();

$nis         = $siswa['nis'];
$namaSiswa   = $siswa['nama_siswa'];
$idKelas     = (int) $siswa['id_kelas'];
$tahunMasuk  = (int) $siswa['tahun_masuk'];
$statusSiswa = $siswa['status_siswa'];
$username    = $siswa['username'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis         = trim((string) ($_POST['nis'] ?? ''));
    $namaSiswa   = trim((string) ($_POST['nama_siswa'] ?? ''));
    $idKelas     = (int) ($_POST['id_kelas'] ?? 0);
    $tahunMasuk  = (int) ($_POST['tahun_masuk'] ?? 0);
    $statusSiswa = trim((string) ($_POST['status_siswa'] ?? 'aktif'));
    $username    = trim((string) ($_POST['username'] ?? ''));
    $newPass     = (string) ($_POST['password'] ?? '');

    if ($nis === '' || $namaSiswa === '' || $idKelas <= 0 || $username === '') {
        $error = 'NIS, nama siswa, kelas, dan username wajib diisi.';
    } elseif ($tahunMasuk < 2000 || $tahunMasuk > 2100) {
        $error = 'Tahun masuk minimal 2000.';
    } elseif (!in_array($statusSiswa, ['aktif', 'lulus', 'pindah', 'keluar'], true)) {
        $error = 'Status siswa tidak valid.';
    } elseif ($newPass !== '' && strlen($newPass) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } else {
        try {
            $pdo->beginTransaction();

            $updSiswa = $pdo->prepare('
                UPDATE siswa
                SET nis = ?, nama_siswa = ?, id_kelas = ?, tahun_masuk = ?, status_siswa = ?
                WHERE id_siswa = ?
            ');
            $updSiswa->execute([$nis, $namaSiswa, $idKelas, $tahunMasuk, $statusSiswa, $idSiswa]);

            if ($newPass !== '') {
                $updUser = $pdo->prepare('UPDATE users SET username = ?, password_hash = ? WHERE id_user = ?');
                $updUser->execute([$username, password_hash($newPass, PASSWORD_DEFAULT), $siswa['id_user']]);
            } else {
                $updUser = $pdo->prepare('UPDATE users SET username = ? WHERE id_user = ?');
                $updUser->execute([$username, $siswa['id_user']]);
            }

            $pdo->commit();
            setFlash('success', 'Data siswa berhasil diperbarui.');
            redirect('modules/siswa/index.php');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = friendlyDbError($e, 'Gagal memperbarui data siswa.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Siswa</h1>
    </div>
    <a href="<?= e(url('modules/siswa/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" id="nis" name="nis" class="form-control" maxlength="20" value="<?= e($nis) ?>" required>
        </div>

        <div class="form-group">
            <label for="nama_siswa" class="form-label">Nama Lengkap Siswa</label>
            <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" maxlength="100" value="<?= e($namaSiswa) ?>" required>
        </div>

        <div class="form-group">
            <label for="id_kelas" class="form-label">Kelas</label>
            <select id="id_kelas" name="id_kelas" class="form-control" required>
                <?php foreach ($kelasList as $k): ?>
                    <option value="<?= e($k['id_kelas']) ?>" <?= $idKelas === (int) $k['id_kelas'] ? 'selected' : '' ?>>
                        <?= e($k['nama_kelas']) ?> (<?= e($k['tahun_ajaran']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tahun_masuk" class="form-label">Tahun Masuk</label>
            <input type="number" id="tahun_masuk" name="tahun_masuk" class="form-control" min="2000" max="2100" value="<?= e($tahunMasuk) ?>" required>
        </div>

        <div class="form-group">
            <label for="status_siswa" class="form-label">Status Siswa</label>
            <select id="status_siswa" name="status_siswa" class="form-control" required>
                <?php foreach (['aktif', 'lulus', 'pindah', 'keluar'] as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusSiswa === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
                <?php endforeach; ?>
            </select>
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
            <a href="<?= e(url('modules/siswa/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
