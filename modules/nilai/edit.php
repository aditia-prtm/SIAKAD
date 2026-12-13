<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireRole(['admin', 'guru']);
$role = $user['role'];
$pageTitle = 'Edit Nilai';

$idNilai = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT n.id_nilai, n.jenis_penilaian, n.skor, n.semester,
           s.nis, s.nama_siswa,
           k.nama_kelas, m.nama_mapel,
           p.id_guru, g.nama_guru
    FROM nilai n
    JOIN siswa s      ON s.id_siswa      = n.id_siswa
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    JOIN kelas k      ON k.id_kelas      = p.id_kelas
    JOIN mapel m      ON m.id_mapel      = p.id_mapel
    JOIN guru g       ON g.id_guru       = p.id_guru
    WHERE n.id_nilai = ?
    LIMIT 1
');
$stmt->execute([$idNilai]);
$nilai = $stmt->fetch();

if (!$nilai) {
    setFlash('danger', 'Data nilai tidak ditemukan.');
    redirect('modules/nilai/index.php');
}

if ($role === 'guru' && (int) $nilai['id_guru'] !== (int) $user['profile_id']) {
    setFlash('danger', 'Anda tidak berhak mengubah nilai milik guru lain.');
    redirect('modules/nilai/index.php');
}

$skor = (string) $nilai['skor'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skorRaw = trim((string) ($_POST['skor'] ?? ''));

    if ($skorRaw === '' || !is_numeric($skorRaw) || (float) $skorRaw < 0 || (float) $skorRaw > 100) {
        $error = 'Skor harus berupa angka antara 0 sampai 100.';
        $skor = $skorRaw;
    } else {
        try {
            $upd = $pdo->prepare('UPDATE nilai SET skor = ? WHERE id_nilai = ?');
            $upd->execute([round((float) $skorRaw, 2), $idNilai]);

            setFlash('success', 'Nilai berhasil diperbarui.');
            redirect('modules/nilai/index.php');
        } catch (PDOException $e) {
            $error = friendlyDbError($e, 'Gagal memperbarui nilai.');
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Nilai</h1>
        <p class="page-subtitle"><?= e($nilai['nama_siswa']) ?> &mdash; <?= e($nilai['nama_mapel']) ?> (<?= e($nilai['nama_kelas']) ?>)</p>
    </div>
    <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <dl class="detail-list" style="margin-bottom: 1.25rem;">
        <dt>Siswa</dt>
        <dd><?= e($nilai['nama_siswa']) ?> (<code><?= e($nilai['nis']) ?></code>)</dd>
        <dt>Kelas / Mapel</dt>
        <dd><?= e($nilai['nama_kelas']) ?> &mdash; <?= e($nilai['nama_mapel']) ?></dd>
        <dt>Guru Pengampu</dt>
        <dd><?= e($nilai['nama_guru']) ?></dd>
        <dt>Penilaian</dt>
        <dd><?= e($nilai['jenis_penilaian']) ?> (Semester <?= e($nilai['semester']) ?>)</dd>
    </dl>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="skor" class="form-label">Skor (0 &ndash; 100)</label>
            <input type="number" id="skor" name="skor" class="form-control" min="0" max="100" step="0.01" value="<?= e($skor) ?>" required autofocus>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
