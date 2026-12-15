<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireRole(['admin', 'guru']);
$isAdmin = $user['role'] === 'admin';
$pageTitle = 'Data Kelas';

$q = trim((string) ($_GET['q'] ?? ''));

$sql = '
    SELECT k.id_kelas, k.nama_kelas, k.tahun_ajaran,
           g.id_guru, g.nama_guru AS wali_kelas,
           COUNT(DISTINCT s.id_siswa) AS jumlah_siswa,
           COUNT(DISTINCT p.id_pengajaran) AS jumlah_pengajaran
    FROM kelas k
    JOIN guru g ON g.id_guru = k.id_guru_wali
    LEFT JOIN siswa s ON s.id_kelas = k.id_kelas
    LEFT JOIN pengajaran p ON p.id_kelas = k.id_kelas
';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE k.nama_kelas LIKE ? OR k.tahun_ajaran LIKE ? OR g.nama_guru LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}
$sql .= ' GROUP BY k.id_kelas, k.nama_kelas, k.tahun_ajaran, g.id_guru, g.nama_guru ORDER BY k.tahun_ajaran DESC, k.nama_kelas';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$kelasList = $stmt->fetchAll();

$groupedKelas = [];
if ($q === '') {
    foreach ($kelasList as $row) {
        $parts = explode('-', (string) $row['nama_kelas'], 2);
        $tingkat = count($parts) > 1 && trim($parts[0]) !== '' ? 'Tingkat ' . trim($parts[0]) : 'Lainnya';
        $groupedKelas[$tingkat][] = $row;
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Kelas</h1>
        <p class="page-subtitle">Daftar kelas, wali kelas, dan jumlah siswa (Q02)<?= $q === '' ? ' dikelompokkan berdasarkan tingkat.' : '.' ?></p>
    </div>
    <?php if ($isAdmin): ?>
        <a href="<?= e(url('modules/kelas/create.php')) ?>" class="btn">+ Tambah Kelas</a>
    <?php endif; ?>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <div class="toolbar" style="margin-bottom: 0;">
        <form method="get" action="" class="search-form">
            <input type="text" name="q" class="form-control" style="width: 260px;" value="<?= e($q) ?>" placeholder="Cari kelas, tahun ajaran, atau wali...">
            <button type="submit" class="btn btn-sm">Cari</button>
            <?php if ($q !== ''): ?>
                <a href="<?= e(url('modules/kelas/index.php')) ?>" class="btn btn-sm btn-outline">Reset</a>
            <?php endif; ?>
        </form>
        <span class="page-subtitle">Total: <strong><?= count($kelasList) ?></strong> kelas</span>
    </div>
</div>

<?php if (empty($kelasList)): ?>
    <div class="card">Data kelas tidak ditemukan.</div>
<?php elseif ($q === ''): ?>
    <?php foreach ($groupedKelas as $tingkat => $items): ?>
        <section class="card" style="margin-bottom: 1rem;">
            <div class="toolbar" style="margin-bottom: 0.75rem;">
                <h2 class="card-title" style="margin-bottom: 0;"><?= e($tingkat) ?></h2>
                <span class="badge badge-info"><?= count($items) ?> kelas</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th>Wali Kelas</th>
                            <th>Jumlah Siswa</th>
                            <th>Pengajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $row): ?>
                            <tr>
                                <td><strong><?= e($row['nama_kelas']) ?></strong></td>
                                <td><?= e($row['tahun_ajaran']) ?></td>
                                <td><?= e($row['wali_kelas']) ?></td>
                                <td><?= e($row['jumlah_siswa']) ?> siswa</td>
                                <td><?= e($row['jumlah_pengajaran']) ?> mapel</td>
                                <td>
                                    <div class="actions">
                                        <a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>" class="btn btn-sm btn-outline">Detail</a>
                                        <?php if ($isAdmin): ?>
                                            <a href="<?= e(url('modules/kelas/edit.php?id=' . $row['id_kelas'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                            <form method="post" action="<?= e(url('modules/kelas/delete.php')) ?>" style="display:inline;">
                                                <input type="hidden" name="id_kelas" value="<?= e($row['id_kelas']) ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus kelas <?= e($row['nama_kelas']) ?>?">Hapus</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Pengajaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kelasList as $row): ?>
                        <tr>
                            <td><strong><?= e($row['nama_kelas']) ?></strong></td>
                            <td><?= e($row['tahun_ajaran']) ?></td>
                            <td><?= e($row['wali_kelas']) ?></td>
                            <td><?= e($row['jumlah_siswa']) ?> siswa</td>
                            <td><?= e($row['jumlah_pengajaran']) ?> mapel</td>
                            <td>
                                <div class="actions">
                                    <a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>" class="btn btn-sm btn-outline">Detail</a>
                                    <?php if ($isAdmin): ?>
                                        <a href="<?= e(url('modules/kelas/edit.php?id=' . $row['id_kelas'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <form method="post" action="<?= e(url('modules/kelas/delete.php')) ?>" style="display:inline;">
                                            <input type="hidden" name="id_kelas" value="<?= e($row['id_kelas']) ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus kelas <?= e($row['nama_kelas']) ?>?">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
