<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Edit Pengajaran';

$idPengajaran = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id_pengajaran, id_guru, id_mapel, id_kelas FROM pengajaran WHERE id_pengajaran = ? LIMIT 1');
$stmt->execute([$idPengajaran]);
$pengajaran = $stmt->fetch();

if (!$pengajaran) {
    setFlash('danger', 'Data pengajaran tidak ditemukan.');
    redirect('modules/pengajaran/index.php');
}

$guruList  = $pdo->query('SELECT id_guru, nip, nama_guru FROM guru ORDER BY nama_guru')->fetchAll();
$mapelList = $pdo->query('SELECT id_mapel, kode_mapel, nama_mapel FROM mapel ORDER BY nama_mapel')->fetchAll();
$kelasList = $pdo->query('SELECT id_kelas, nama_kelas, tahun_ajaran FROM kelas ORDER BY tahun_ajaran DESC, nama_kelas')->fetchAll();

$idGuru  = (int) $pengajaran['id_guru'];
$idMapel = (int) $pengajaran['id_mapel'];
$idKelas = (int) $pengajaran['id_kelas'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idGuru  = (int) ($_POST['id_guru'] ?? 0);
    $idMapel = (int) ($_POST['id_mapel'] ?? 0);
    $idKelas = (int) ($_POST['id_kelas'] ?? 0);

    if ($idGuru <= 0 || $idMapel <= 0 || $idKelas <= 0) {
        $error = 'Guru, mata pelajaran, dan kelas wajib dipilih.';
    } else {
        try {
            $upd = $pdo->prepare('UPDATE pengajaran SET id_guru = ?, id_mapel = ?, id_kelas = ? WHERE id_pengajaran = ?');
            $upd->execute([$idGuru, $idMapel, $idKelas, $idPengajaran]);

            setFlash('success', 'Data pengajaran berhasil diperbarui.');
            redirect('modules/pengajaran/index.php');
        } catch (PDOException $e) {
            $error = friendlyDbError($e, 'Gagal memperbarui data pengajaran.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Pengajaran</h1>
    </div>
    <a href="<?= e(url('modules/pengajaran/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="id_guru" class="form-label">Guru</label>
            <select id="id_guru" name="id_guru" class="form-control" required>
                <?php foreach ($guruList as $g): ?>
                    <option value="<?= e($g['id_guru']) ?>" <?= $idGuru === (int) $g['id_guru'] ? 'selected' : '' ?>>
                        <?= e($g['nama_guru']) ?> (<?= e($g['nip']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_mapel" class="form-label">Mata Pelajaran</label>
            <select id="id_mapel" name="id_mapel" class="form-control" required>
                <?php foreach ($mapelList as $m): ?>
                    <option value="<?= e($m['id_mapel']) ?>" <?= $idMapel === (int) $m['id_mapel'] ? 'selected' : '' ?>>
                        <?= e($m['kode_mapel']) ?> - <?= e($m['nama_mapel']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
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

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="<?= e(url('modules/pengajaran/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
