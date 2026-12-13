<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireLogin();
$role = $user['role'];
$canEdit = in_array($role, ['admin', 'guru'], true);
$pageTitle = $role === 'siswa' ? 'Nilai Saya' : 'Data Nilai';

$q            = trim((string) ($_GET['q'] ?? ''));
$filterKelas  = (int) ($_GET['kelas'] ?? 0);
$filterMapel  = (int) ($_GET['mapel'] ?? 0);
$filterJenis  = trim((string) ($_GET['jenis'] ?? ''));
$filterSem    = (int) ($_GET['semester'] ?? 0);

$kelasOptions = $canEdit ? $pdo->query('SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas')->fetchAll() : [];
$mapelOptions = $pdo->query('SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel')->fetchAll();

$sql = '
    SELECT n.id_nilai, n.jenis_penilaian, n.skor, n.semester,
           s.id_siswa, s.nis, s.nama_siswa,
           k.nama_kelas,
           m.kode_mapel, m.nama_mapel,
           g.nama_guru
    FROM nilai n
    JOIN siswa s      ON s.id_siswa      = n.id_siswa
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    JOIN kelas k      ON k.id_kelas      = p.id_kelas
    JOIN mapel m      ON m.id_mapel      = p.id_mapel
    JOIN guru g       ON g.id_guru       = p.id_guru
    WHERE 1=1
';
$params = [];

if ($role === 'guru') {
    $sql .= ' AND p.id_guru = ?';
    $params[] = (int) $user['profile_id'];
} elseif ($role === 'siswa') {
    $sql .= ' AND n.id_siswa = ?';
    $params[] = (int) $user['profile_id'];
}

if ($canEdit && $q !== '') {
    $sql .= ' AND (s.nis LIKE ? OR s.nama_siswa LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}

if ($canEdit && $filterKelas > 0) {
    $sql .= ' AND p.id_kelas = ?';
    $params[] = $filterKelas;
}

if ($filterMapel > 0) {
    $sql .= ' AND p.id_mapel = ?';
    $params[] = $filterMapel;
}

if (in_array($filterJenis, ['tugas', 'UTS', 'UAS'], true)) {
    $sql .= ' AND n.jenis_penilaian = ?';
    $params[] = $filterJenis;
}

if (in_array($filterSem, [1, 2], true)) {
    $sql .= ' AND n.semester = ?';
    $params[] = $filterSem;
}

$sql .= ' ORDER BY n.semester, k.nama_kelas, s.nama_siswa, m.nama_mapel, FIELD(n.jenis_penilaian, "tugas", "UTS", "UAS")';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$nilaiList = $stmt->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($pageTitle) ?></h1>
        <p class="page-subtitle">
            <?php if ($role === 'admin'): ?>
                Seluruh catatan nilai tugas, UTS, dan UAS siswa.
            <?php elseif ($role === 'guru'): ?>
                Daftar nilai siswa pada kelas dan mata pelajaran yang Anda ampu.
            <?php else: ?>
                Daftar nilai Anda pada semester 1 dan 2.
            <?php endif; ?>
        </p>
    </div>
    <?php if ($canEdit): ?>
        <a href="<?= e(url('modules/nilai/create.php')) ?>" class="btn">+ Input Nilai</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="toolbar">
        <form method="get" action="" class="search-form">
            <?php if ($canEdit): ?>
                <input type="text" name="q" class="form-control" style="width: 190px;" value="<?= e($q) ?>" placeholder="Cari NIS / nama siswa...">
                <select name="kelas" class="form-control" style="width: 145px;">
                    <option value="">Semua Kelas</option>
                    <?php foreach ($kelasOptions as $k): ?>
                        <option value="<?= e($k['id_kelas']) ?>" <?= $filterKelas === (int) $k['id_kelas'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <select name="mapel" class="form-control" style="width: 165px;">
                <option value="">Semua Mapel</option>
                <?php foreach ($mapelOptions as $m): ?>
                    <option value="<?= e($m['id_mapel']) ?>" <?= $filterMapel === (int) $m['id_mapel'] ? 'selected' : '' ?>>
                        <?= e($m['nama_mapel']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="jenis" class="form-control" style="width: 130px;">
                <option value="">Semua Jenis</option>
                <?php foreach (['tugas', 'UTS', 'UAS'] as $j): ?>
                    <option value="<?= e($j) ?>" <?= $filterJenis === $j ? 'selected' : '' ?>><?= e($j) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="semester" class="form-control" style="width: 130px;">
                <option value="">Semua Sem.</option>
                <option value="1" <?= $filterSem === 1 ? 'selected' : '' ?>>Semester 1</option>
                <option value="2" <?= $filterSem === 2 ? 'selected' : '' ?>>Semester 2</option>
            </select>

            <button type="submit" class="btn btn-sm">Filter</button>
            <?php if ($q !== '' || $filterKelas > 0 || $filterMapel > 0 || $filterJenis !== '' || $filterSem > 0): ?>
                <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm btn-outline">Reset</a>
            <?php endif; ?>
        </form>
        <span class="page-subtitle">Total: <strong><?= count($nilaiList) ?></strong> entri</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Sem</th>
                    <?php if ($role !== 'siswa'): ?>
                        <th>Kelas</th>
                        <th>Siswa</th>
                    <?php endif; ?>
                    <th>Mapel</th>
                    <?php if ($role !== 'guru'): ?>
                        <th>Guru</th>
                    <?php endif; ?>
                    <th>Jenis</th>
                    <th>Skor</th>
                    <?php if ($canEdit): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($nilaiList)): ?>
                    <tr><td colspan="8">Belum ada data nilai sesuai filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($nilaiList as $row): ?>
                        <tr>
                            <td><?= e($row['semester']) ?></td>
                            <?php if ($role !== 'siswa'): ?>
                                <td><?= e($row['nama_kelas']) ?></td>
                                <td>
                                    <strong><?= e($row['nama_siswa']) ?></strong><br>
                                    <small class="page-subtitle"><?= e($row['nis']) ?></small>
                                </td>
                            <?php endif; ?>
                            <td>
                                <code><?= e($row['kode_mapel']) ?></code> <?= e($row['nama_mapel']) ?>
                            </td>
                            <?php if ($role !== 'guru'): ?>
                                <td><?= e($row['nama_guru']) ?></td>
                            <?php endif; ?>
                            <td><span class="badge badge-secondary"><?= e($row['jenis_penilaian']) ?></span></td>
                            <td>
                                <?php $skor = (float) $row['skor']; ?>
                                <span class="badge <?= $skor >= 75 ? 'badge-success' : ($skor >= 65 ? 'badge-warning' : 'badge-danger') ?>">
                                    <?= e(number_format($skor, 2)) ?>
                                </span>
                            </td>
                            <?php if ($canEdit): ?>
                                <td>
                                    <div class="actions">
                                        <a href="<?= e(url('modules/nilai/edit.php?id=' . $row['id_nilai'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <form method="post" action="<?= e(url('modules/nilai/delete.php')) ?>" style="display:inline;">
                                            <input type="hidden" name="id_nilai" value="<?= e($row['id_nilai']) ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus nilai <?= e($row['jenis_penilaian']) ?> untuk <?= e($row['nama_siswa']) ?>?">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
