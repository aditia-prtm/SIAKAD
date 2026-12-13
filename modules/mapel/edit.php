<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Edit Mata Pelajaran';

$idMapel = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id_mapel, kode_mapel, nama_mapel FROM mapel WHERE id_mapel = ? LIMIT 1');
$stmt->execute([$idMapel]);
$mapel = $stmt->fetch();

if (!$mapel) {
    setFlash('danger', 'Data mata pelajaran tidak ditemukan.');
    redirect('modules/mapel/index.php');
}

$kodeMapel = $mapel['kode_mapel'];
$namaMapel = $mapel['nama_mapel'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeMapel = strtoupper(trim((string) ($_POST['kode_mapel'] ?? '')));
    $namaMapel = trim((string) ($_POST['nama_mapel'] ?? ''));

    if ($kodeMapel === '' || $namaMapel === '') {
        $error = 'Kode mapel dan nama mapel wajib diisi.';
    } else {
        try {
            $upd = $pdo->prepare('UPDATE mapel SET kode_mapel = ?, nama_mapel = ? WHERE id_mapel = ?');
            $upd->execute([$kodeMapel, $namaMapel, $idMapel]);

            setFlash('success', 'Mata pelajaran berhasil diperbarui.');
            redirect('modules/mapel/index.php');
        } catch (PDOException $e) {
            $error = friendlyDbError($e, 'Gagal memperbarui mata pelajaran.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Mata Pelajaran</h1>
    </div>
    <a href="<?= e(url('modules/mapel/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="kode_mapel" class="form-label">Kode Mapel</label>
            <input type="text" id="kode_mapel" name="kode_mapel" class="form-control" maxlength="10" value="<?= e($kodeMapel) ?>" required>
        </div>

        <div class="form-group">
            <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
            <input type="text" id="nama_mapel" name="nama_mapel" class="form-control" maxlength="100" value="<?= e($namaMapel) ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="<?= e(url('modules/mapel/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
