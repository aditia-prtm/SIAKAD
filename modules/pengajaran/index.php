<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireRole(['admin', 'guru']);
$isAdmin = $user['role'] === 'admin';
$pageTitle = 'Data Pengajaran';

$filterGuru  = $isAdmin ? (int) ($_GET['guru'] ?? 0) : (int) $user['profile_id'];
$filterKelas = (int) ($_GET['kelas'] ?? 0);
$filterMapel = (int) ($_GET['mapel'] ?? 0);

$guruOptions  = $isAdmin ? $pdo->query('SELECT id_guru, nama_guru FROM guru ORDER BY nama_guru')->fetchAll() : [];
$kelasOptions = $pdo->query('SELECT id_kelas, nama_kelas, tahun_ajaran FROM kelas ORDER BY tahun_ajaran DESC, nama_kelas')->fetchAll();
$mapelOptions = $pdo->query('SELECT id_mapel, kode_mapel, nama_mapel FROM mapel ORDER BY nama_mapel')->fetchAll();

$sql = '
    SELECT p.id_pengajaran,
           g.id_guru, g.nama_guru,
           m.id_mapel, m.kode_mapel, m.nama_mapel,
           k.id_kelas, k.nama_kelas, k.tahun_ajaran,
           COUNT(n.id_nilai) AS jumlah_nilai
    FROM pengajaran p
    JOIN guru g  ON g.id_guru  = p.id_guru
    JOIN mapel m ON m.id_mapel = p.id_mapel
    JOIN kelas k ON k.id_kelas = p.id_kelas
    LEFT JOIN nilai n ON n.id_pengajaran = p.id_pengajaran
    WHERE 1=1
';
$params = [];

if ($filterGuru > 0) {
    $sql .= ' AND p.id_guru = ?';
    $params[] = $filterGuru;
}
if ($filterKelas > 0) {
    $sql .= ' AND p.id_kelas = ?';
    $params[] = $filterKelas;
}
if ($filterMapel > 0) {
    $sql .= ' AND p.id_mapel = ?';
    $params[] = $filterMapel;
}

$sql .= ' GROUP BY p.id_pengajaran, g.id_guru, g.nama_guru, m.id_mapel, m.kode_mapel, m.nama_mapel, k.id_kelas, k.nama_kelas, k.tahun_ajaran ORDER BY g.nama_guru, k.nama_kelas, m.nama_mapel';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pengajaranList = $stmt->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Pengajaran</h1>
        <p class="page-subtitle"><?= $isAdmin ? 'Penugasan guru mengajar mata pelajaran di kelas (Q03).' : 'Daftar kelas dan mata pelajaran yang Anda ampu.' ?></p>
    </div>
    <?php if ($isAdmin): ?>
        <a href="<?= e(url('modules/pengajaran/create.php')) ?>" class="btn">+ Tambah Pengajaran</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="toolbar">
        <form method="get" action="" class="search-form">
            <?php if ($isAdmin): ?>
                <select name="guru" class="form-control" style="width: 190px;">
                    <option value="">Semua Guru</option>
                    <?php foreach ($guruOptions as $g): ?>
                        <option value="<?= e($g['id_guru']) ?>" <?= $filterGuru === (int) $g['id_guru'] ? 'selected' : '' ?>>
                            <?= e($g['nama_guru']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <select name="kelas" class="form-control" style="width: 160px;">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelasOptions as $k): ?>
                    <option value="<?= e($k['id_kelas']) ?>" <?= $filterKelas === (int) $k['id_kelas'] ? 'selected' : '' ?>>
                        <?= e($k['nama_kelas']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="mapel" class="form-control" style="width: 180px;">
                <option value="">Semua Mapel</option>
                <?php foreach ($mapelOptions as $m): ?>
                    <option value="<?= e($m['id_mapel']) ?>" <?= $filterMapel === (int) $m['id_mapel'] ? 'selected' : '' ?>>
                        <?= e($m['nama_mapel']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-sm">Filter</button>
            <?php if (($isAdmin && $filterGuru > 0) || $filterKelas > 0 || $filterMapel > 0): ?>
                <a href="<?= e(url('modules/pengajaran/index.php')) ?>" class="btn btn-sm btn-outline">Reset</a>
            <?php endif; ?>
        </form>
        <span class="page-subtitle">Total: <strong><?= count($pengajaranList) ?></strong> pengajaran</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Guru</th>
                    <th>Kode</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Entri Nilai</th>
                    <?php if ($isAdmin): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengajaranList)): ?>
                    <tr><td colspan="<?= $isAdmin ? '7' : '6' ?>">Data pengajaran tidak ditemukan.</td></tr>
                <?php else: ?>
                    <?php foreach ($pengajaranList as $row): ?>
                        <tr>
                            <td><strong><?= e($row['nama_guru']) ?></strong></td>
                            <td><code><?= e($row['kode_mapel']) ?></code></td>
                            <td><?= e($row['nama_mapel']) ?></td>
                            <td><a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>"><?= e($row['nama_kelas']) ?></a></td>
                            <td><?= e($row['tahun_ajaran']) ?></td>
                            <td><?= e($row['jumlah_nilai']) ?></td>
                            <?php if ($isAdmin): ?>
                                <td>
                                    <div class="actions">
                                        <a href="<?= e(url('modules/pengajaran/edit.php?id=' . $row['id_pengajaran'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <form method="post" action="<?= e(url('modules/pengajaran/delete.php')) ?>" style="display:inline;">
                                            <input type="hidden" name="id_pengajaran" value="<?= e($row['id_pengajaran']) ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus penugasan <?= e($row['nama_mapel']) ?> di <?= e($row['nama_kelas']) ?>?">Hapus</button>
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
