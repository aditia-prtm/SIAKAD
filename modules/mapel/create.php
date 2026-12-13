<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Tambah Mata Pelajaran';

$kodeMapel = '';
$namaMapel = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeMapel = strtoupper(trim((string) ($_POST['kode_mapel'] ?? '')));
    $namaMapel = trim((string) ($_POST['nama_mapel'] ?? ''));

    if ($kodeMapel === '' || $namaMapel === '') {
        $error = 'Kode mapel dan nama mapel wajib diisi.';
    } elseif (strlen($kodeMapel) > 10 || strlen($namaMapel) > 100) {
        $error = 'Panjang input melebihi batas kolom.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO mapel (kode_mapel, nama_mapel) VALUES (?, ?)');
            $stmt->execute([$kodeMapel, $namaMapel]);

            setFlash('success', 'Mata pelajaran berhasil ditambahkan.');
            redirect('modules/mapel/index.php');
        } catch (PDOException $e) {
            $error = friendlyDbError($e, 'Gagal menambahkan mata pelajaran.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Mata Pelajaran</h1>
    </div>
    <a href="<?= e(url('modules/mapel/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="kode_mapel" class="form-label">Kode Mapel (maks. 10 karakter)</label>
            <input type="text" id="kode_mapel" name="kode_mapel" class="form-control" maxlength="10" value="<?= e($kodeMapel) ?>" placeholder="Contoh: INF" required>
        </div>

        <div class="form-group">
            <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
            <input type="text" id="nama_mapel" name="nama_mapel" class="form-control" maxlength="100" value="<?= e($namaMapel) ?>" placeholder="Contoh: Informatika" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Mapel</button>
            <a href="<?= e(url('modules/mapel/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
