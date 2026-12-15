<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Data Guru';

$q = trim((string) ($_GET['q'] ?? ''));

$sql = "
    SELECT g.id_guru, g.id_user, g.nip, g.nama_guru, u.username,
           COUNT(DISTINCT p.id_pengajaran) AS jumlah_pengajaran,
           COUNT(DISTINCT k.id_kelas) AS jumlah_wali
    FROM guru g
    JOIN users u ON u.id_user = g.id_user
    LEFT JOIN pengajaran p ON p.id_guru = g.id_guru
    LEFT JOIN kelas k ON k.id_guru_wali = g.id_guru
";

$params = [];
if ($q !== '') {
    $sql .= ' WHERE g.nip LIKE ? OR g.nama_guru LIKE ? OR u.username LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}

$sql .= ' GROUP BY g.id_guru, g.id_user, g.nip, g.nama_guru, u.username ORDER BY g.nama_guru';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$guruList = $stmt->fetchAll();

$groupedGuru = [];
if ($q === '') {
    foreach ($guruList as $row) {
        if ((int) $row['jumlah_wali'] > 0) {
            $group = 'Wali Kelas';
        } elseif ((int) $row['jumlah_pengajaran'] > 0) {
            $group = 'Guru Mata Pelajaran';
        } else {
            $group = 'Belum Ada Penugasan';
        }
        $groupedGuru[$group][] = $row;
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Guru</h1>
        <p class="page-subtitle">Kelola akun dan profil guru<?= $q === '' ? ', dikelompokkan berdasarkan peran mengajar.' : ' beserta beban mengajar.' ?></p>
    </div>
    <a href="<?= e(url('modules/guru/create.php')) ?>" class="btn">+ Tambah Guru</a>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <div class="toolbar" style="margin-bottom: 0;">
        <form method="get" action="" class="search-form">
            <input type="text" name="q" class="form-control" style="width: 260px;" value="<?= e($q) ?>" placeholder="Cari NIP, nama, atau username...">
            <button type="submit" class="btn btn-sm">Cari</button>
            <?php if ($q !== ''): ?>
                <a href="<?= e(url('modules/guru/index.php')) ?>" class="btn btn-sm btn-outline">Reset</a>
            <?php endif; ?>
        </form>
        <span class="page-subtitle">Total: <strong><?= count($guruList) ?></strong> guru</span>
    </div>
</div>

<?php if (empty($guruList)): ?>
    <div class="card">Data guru tidak ditemukan.</div>
<?php elseif ($q === ''): ?>
    <?php foreach ($groupedGuru as $groupName => $items): ?>
        <section class="card" style="margin-bottom: 1rem;">
            <div class="toolbar" style="margin-bottom: 0.75rem;">
                <h2 class="card-title" style="margin-bottom: 0;"><?= e($groupName) ?></h2>
                <span class="badge badge-info"><?= count($items) ?> guru</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Username</th>
                            <th>Wali Kelas</th>
                            <th>Pengajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $row): ?>
                            <tr>
                                <td><code><?= e($row['nip']) ?></code></td>
                                <td><strong><?= e($row['nama_guru']) ?></strong></td>
                                <td><?= e($row['username']) ?></td>
                                <td><?= e($row['jumlah_wali']) ?> kelas</td>
                                <td><?= e($row['jumlah_pengajaran']) ?> mapel</td>
                                <td>
                                    <div class="actions">
                                        <a href="<?= e(url('modules/guru/detail.php?id=' . $row['id_guru'])) ?>" class="btn btn-sm btn-outline">Detail</a>
                                        <a href="<?= e(url('modules/guru/edit.php?id=' . $row['id_guru'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <form method="post" action="<?= e(url('modules/guru/delete.php')) ?>" style="display:inline;">
                                            <input type="hidden" name="id_guru" value="<?= e($row['id_guru']) ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus data guru <?= e($row['nama_guru']) ?> beserta akunnya?">Hapus</button>
                                        </form>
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
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Username</th>
                        <th>Wali Kelas</th>
                        <th>Pengajaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guruList as $row): ?>
                        <tr>
                            <td><code><?= e($row['nip']) ?></code></td>
                            <td><strong><?= e($row['nama_guru']) ?></strong></td>
                            <td><?= e($row['username']) ?></td>
                            <td><?= e($row['jumlah_wali']) ?> kelas</td>
                            <td><?= e($row['jumlah_pengajaran']) ?> mapel</td>
                            <td>
                                <div class="actions">
                                    <a href="<?= e(url('modules/guru/detail.php?id=' . $row['id_guru'])) ?>" class="btn btn-sm btn-outline">Detail</a>
                                    <a href="<?= e(url('modules/guru/edit.php?id=' . $row['id_guru'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <form method="post" action="<?= e(url('modules/guru/delete.php')) ?>" style="display:inline;">
                                        <input type="hidden" name="id_guru" value="<?= e($row['id_guru']) ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus data guru <?= e($row['nama_guru']) ?> beserta akunnya?">Hapus</button>
                                    </form>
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
