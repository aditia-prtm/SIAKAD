<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Data Mata Pelajaran';

$q = trim((string) ($_GET['q'] ?? ''));

$sql = '
    SELECT m.id_mapel, m.kode_mapel, m.nama_mapel,
           COUNT(p.id_pengajaran) AS jumlah_pengajaran
    FROM mapel m
    LEFT JOIN pengajaran p ON p.id_mapel = m.id_mapel
';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE m.kode_mapel LIKE ? OR m.nama_mapel LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like];
}
$sql .= ' GROUP BY m.id_mapel, m.kode_mapel, m.nama_mapel ORDER BY m.kode_mapel';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$mapelList = $stmt->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Mata Pelajaran</h1>
        <p class="page-subtitle">Daftar mata pelajaran sekolah.</p>
    </div>
    <a href="<?= e(url('modules/mapel/create.php')) ?>" class="btn">+ Tambah Mapel</a>
</div>

<div class="card">
    <div class="toolbar">
        <form method="get" action="" class="search-form">
            <input type="text" name="q" class="form-control" style="width: 260px;" value="<?= e($q) ?>" placeholder="Cari kode atau nama mapel...">
            <button type="submit" class="btn btn-sm">Cari</button>
            <?php if ($q !== ''): ?>
                <a href="<?= e(url('modules/mapel/index.php')) ?>" class="btn btn-sm btn-outline">Reset</a>
            <?php endif; ?>
        </form>
        <span class="page-subtitle">Total: <strong><?= count($mapelList) ?></strong> mapel</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Mapel</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Dipakai di Pengajaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mapelList)): ?>
                    <tr><td colspan="4">Data mata pelajaran tidak ditemukan.</td></tr>
                <?php else: ?>
                    <?php foreach ($mapelList as $row): ?>
                        <tr>
                            <td><code><?= e($row['kode_mapel']) ?></code></td>
                            <td><strong><?= e($row['nama_mapel']) ?></strong></td>
                            <td><?= e($row['jumlah_pengajaran']) ?> kelas</td>
                            <td>
                                <div class="actions">
                                    <a href="<?= e(url('modules/mapel/edit.php?id=' . $row['id_mapel'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <form method="post" action="<?= e(url('modules/mapel/delete.php')) ?>" style="display:inline;">
                                        <input type="hidden" name="id_mapel" value="<?= e($row['id_mapel']) ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus mata pelajaran <?= e($row['nama_mapel']) ?>?">Hapus</button>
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
