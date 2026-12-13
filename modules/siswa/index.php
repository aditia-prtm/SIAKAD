<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Data Siswa';

$q = trim((string) ($_GET['q'] ?? ''));
$filterKelas = (int) ($_GET['kelas'] ?? 0);
$filterStatus = trim((string) ($_GET['status'] ?? ''));

$kelasOptions = $pdo->query('SELECT id_kelas, nama_kelas, tahun_ajaran FROM kelas ORDER BY tahun_ajaran DESC, nama_kelas')->fetchAll();
$statusOptions = ['aktif', 'lulus', 'pindah', 'keluar'];

$sql = '
    SELECT s.id_siswa, s.id_user, s.nis, s.nama_siswa, s.tahun_masuk, s.status_siswa,
           k.id_kelas, k.nama_kelas, u.username
    FROM siswa s
    JOIN kelas k ON k.id_kelas = s.id_kelas
    JOIN users u ON u.id_user = s.id_user
    WHERE 1=1
';
$params = [];

if ($q !== '') {
    $sql .= ' AND (s.nis LIKE ? OR s.nama_siswa LIKE ? OR u.username LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($filterKelas > 0) {
    $sql .= ' AND s.id_kelas = ?';
    $params[] = $filterKelas;
}

if (in_array($filterStatus, $statusOptions, true)) {
    $sql .= ' AND s.status_siswa = ?';
    $params[] = $filterStatus;
}

$sql .= ' ORDER BY k.nama_kelas, s.nama_siswa';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$siswaList = $stmt->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Siswa</h1>
        <p class="page-subtitle">Kelola akun, kelas, dan status akademik siswa.</p>
    </div>
    <a href="<?= e(url('modules/siswa/create.php')) ?>" class="btn">+ Tambah Siswa</a>
</div>

<div class="card">
    <div class="toolbar">
        <form method="get" action="" class="search-form">
            <input type="text" name="q" class="form-control" style="width: 220px;" value="<?= e($q) ?>" placeholder="Cari NIS, nama, username...">
            <select name="kelas" class="form-control" style="width: 170px;">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelasOptions as $k): ?>
                    <option value="<?= e($k['id_kelas']) ?>" <?= $filterKelas === (int) $k['id_kelas'] ? 'selected' : '' ?>>
                        <?= e($k['nama_kelas']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="status" class="form-control" style="width: 140px;">
                <option value="">Semua Status</option>
                <?php foreach ($statusOptions as $st): ?>
                    <option value="<?= e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>>
                        <?= e(ucfirst($st)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm">Filter</button>
            <?php if ($q !== '' || $filterKelas > 0 || $filterStatus !== ''): ?>
                <a href="<?= e(url('modules/siswa/index.php')) ?>" class="btn btn-sm btn-outline">Reset</a>
            <?php endif; ?>
        </form>
        <span class="page-subtitle">Total: <strong><?= count($siswaList) ?></strong> siswa</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Angkatan</th>
                    <th>Status</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($siswaList)): ?>
                    <tr><td colspan="7">Data siswa tidak ditemukan.</td></tr>
                <?php else: ?>
                    <?php foreach ($siswaList as $row): ?>
                        <tr>
                            <td><code><?= e($row['nis']) ?></code></td>
                            <td><strong><?= e($row['nama_siswa']) ?></strong></td>
                            <td><?= e($row['nama_kelas']) ?></td>
                            <td><?= e($row['tahun_masuk']) ?></td>
                            <td><span class="badge <?= e(badgeStatusSiswa($row['status_siswa'])) ?>"><?= e($row['status_siswa']) ?></span></td>
                            <td><?= e($row['username']) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="<?= e(url('modules/siswa/detail.php?id=' . $row['id_siswa'])) ?>" class="btn btn-sm btn-outline">Detail</a>
                                    <a href="<?= e(url('modules/siswa/edit.php?id=' . $row['id_siswa'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <form method="post" action="<?= e(url('modules/siswa/delete.php')) ?>" style="display:inline;">
                                        <input type="hidden" name="id_siswa" value="<?= e($row['id_siswa']) ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus siswa <?= e($row['nama_siswa']) ?> beserta akun dan seluruh nilainya?">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
