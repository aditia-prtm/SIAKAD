<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Edit Kelas';

$idKelas = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id_kelas, nama_kelas, tahun_ajaran, id_guru_wali FROM kelas WHERE id_kelas = ? LIMIT 1');
$stmt->execute([$idKelas]);
$kelas = $stmt->fetch();

if (!$kelas) {
    setFlash('danger', 'Data kelas tidak ditemukan.');
    redirect('modules/kelas/index.php');
}

$guruList = $pdo->query('SELECT id_guru, nip, nama_guru FROM guru ORDER BY nama_guru')->fetchAll();

$namaKelas   = $kelas['nama_kelas'];
$tahunAjaran = $kelas['tahun_ajaran'];
$idGuruWali  = (int) $kelas['id_guru_wali'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKelas   = trim((string) ($_POST['nama_kelas'] ?? ''));
    $tahunAjaran = trim((string) ($_POST['tahun_ajaran'] ?? ''));
    $idGuruWali  = (int) ($_POST['id_guru_wali'] ?? 0);

    if ($namaKelas === '' || $tahunAjaran === '' || $idGuruWali <= 0) {
        $error = 'Semua field wajib diisi.';
    } elseif (!preg_match('/^[0-9]{4}\/[0-9]{4}$/', $tahunAjaran)) {
        $error = 'Format tahun ajaran harus YYYY/YYYY (contoh: 2026/2027).';
    } else {
        try {
            $upd = $pdo->prepare('UPDATE kelas SET nama_kelas = ?, tahun_ajaran = ?, id_guru_wali = ? WHERE id_kelas = ?');
            $upd->execute([$namaKelas, $tahunAjaran, $idGuruWali, $idKelas]);

            setFlash('success', 'Data kelas berhasil diperbarui.');
            redirect('modules/kelas/index.php');
        } catch (PDOException $e) {
            $error = friendlyDbError($e, 'Gagal memperbarui data kelas.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Kelas</h1>
    </div>
    <a href="<?= e(url('modules/kelas/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" id="nama_kelas" name="nama_kelas" class="form-control" maxlength="30" value="<?= e($namaKelas) ?>" required>
        </div>

        <div class="form-group">
            <label for="tahun_ajaran" class="form-label">Tahun Ajaran (YYYY/YYYY)</label>
            <input type="text" id="tahun_ajaran" name="tahun_ajaran" class="form-control" maxlength="9" value="<?= e($tahunAjaran) ?>" required>
        </div>

        <div class="form-group">
            <label for="id_guru_wali" class="form-label">Wali Kelas</label>
            <select id="id_guru_wali" name="id_guru_wali" class="form-control" required>
                <?php foreach ($guruList as $g): ?>
                    <option value="<?= e($g['id_guru']) ?>" <?= $idGuruWali === (int) $g['id_guru'] ? 'selected' : '' ?>>
                        <?= e($g['nama_guru']) ?> (<?= e($g['nip']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="<?= e(url('modules/kelas/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
