<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');
$pageTitle = 'Detail Guru';

$idGuru = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT g.id_guru, g.nip, g.nama_guru, u.username
    FROM guru g
    JOIN users u ON u.id_user = g.id_user
    WHERE g.id_guru = ?
    LIMIT 1
');
$stmt->execute([$idGuru]);
$guru = $stmt->fetch();

if (!$guru) {
    setFlash('danger', 'Data guru tidak ditemukan.');
    redirect('modules/guru/index.php');
}

$stmtWali = $pdo->prepare('SELECT id_kelas, nama_kelas, tahun_ajaran FROM kelas WHERE id_guru_wali = ? ORDER BY tahun_ajaran DESC, nama_kelas');
$stmtWali->execute([$idGuru]);
$kelasWali = $stmtWali->fetchAll();

$stmtAjar = $pdo->prepare('
    SELECT m.kode_mapel, m.nama_mapel, k.id_kelas, k.nama_kelas, k.tahun_ajaran
    FROM pengajaran p
    JOIN mapel m ON m.id_mapel = p.id_mapel
    JOIN kelas k ON k.id_kelas = p.id_kelas
    WHERE p.id_guru = ?
    ORDER BY k.nama_kelas, m.nama_mapel
');
$stmtAjar->execute([$idGuru]);
$pengajaran = $stmtAjar->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($guru['nama_guru']) ?></h1>
        <p class="page-subtitle">Detail profil guru, perwalian kelas, dan daftar pengajaran.</p>
    </div>
    <div class="actions">
        <a href="<?= e(url('modules/guru/edit.php?id=' . $guru['id_guru'])) ?>" class="btn btn-sm">Edit</a>
        <a href="<?= e(url('modules/guru/index.php')) ?>" class="btn btn-sm btn-outline">Kembali</a>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <h2 class="card-title">Informasi Guru</h2>
    <dl class="detail-list">
        <dt>NIP</dt>
        <dd><code><?= e($guru['nip']) ?></code></dd>
        <dt>Nama Guru</dt>
        <dd><?= e($guru['nama_guru']) ?></dd>
        <dt>Username</dt>
        <dd><?= e($guru['username']) ?></dd>
    </dl>
</div>

<div class="grid-2">
    <div class="card">
        <h2 class="card-title">Kelas Perwalian</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kelas</th>
                        <th>Tahun Ajaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kelasWali)): ?>
                        <tr><td colspan="2">Tidak menjadi wali kelas.</td></tr>
                    <?php else: ?>
                        <?php foreach ($kelasWali as $row): ?>
                            <tr>
                                <td><a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>"><?= e($row['nama_kelas']) ?></a></td>
                                <td><?= e($row['tahun_ajaran']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar Pengajaran</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengajaran)): ?>
                        <tr><td colspan="3">Belum ada penugasan mengajar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pengajaran as $row): ?>
                            <tr>
                                <td><code><?= e($row['kode_mapel']) ?></code></td>
                                <td><?= e($row['nama_mapel']) ?></td>
                                <td><a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>"><?= e($row['nama_kelas']) ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
