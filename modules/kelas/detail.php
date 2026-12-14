<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireRole(['admin', 'guru']);
$isAdmin = $user['role'] === 'admin';
$pageTitle = 'Detail Kelas';

$idKelas = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT k.id_kelas, k.nama_kelas, k.tahun_ajaran, g.id_guru, g.nama_guru AS wali_kelas, g.nip
    FROM kelas k
    JOIN guru g ON g.id_guru = k.id_guru_wali
    WHERE k.id_kelas = ?
    LIMIT 1
');
$stmt->execute([$idKelas]);
$kelas = $stmt->fetch();

if (!$kelas) {
    setFlash('danger', 'Data kelas tidak ditemukan.');
    redirect('modules/kelas/index.php');
}

$stmtSiswa = $pdo->prepare('SELECT id_siswa, nis, nama_siswa, tahun_masuk, status_siswa FROM siswa WHERE id_kelas = ? ORDER BY nama_siswa');
$stmtSiswa->execute([$idKelas]);
$siswaList = $stmtSiswa->fetchAll();

$stmtPengajaran = $pdo->prepare('
    SELECT m.kode_mapel, m.nama_mapel, g.nama_guru
    FROM pengajaran p
    JOIN mapel m ON m.id_mapel = p.id_mapel
    JOIN guru g ON g.id_guru = p.id_guru
    WHERE p.id_kelas = ?
    ORDER BY m.nama_mapel
');
$stmtPengajaran->execute([$idKelas]);
$pengajaranList = $stmtPengajaran->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Kelas <?= e($kelas['nama_kelas']) ?></h1>
        <p class="page-subtitle">Tahun Ajaran <?= e($kelas['tahun_ajaran']) ?> &mdash; Wali Kelas: <?= e($kelas['wali_kelas']) ?></p>
    </div>
    <div class="actions">
        <?php if ($isAdmin): ?>
            <a href="<?= e(url('modules/kelas/edit.php?id=' . $kelas['id_kelas'])) ?>" class="btn btn-sm">Edit</a>
        <?php endif; ?>
        <a href="<?= e(url('modules/kelas/index.php')) ?>" class="btn btn-sm btn-outline">Kembali</a>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2 class="card-title">Daftar Siswa (<?= count($siswaList) ?>)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Angkatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($siswaList)): ?>
                        <tr><td colspan="4">Belum ada siswa di kelas ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($siswaList as $s): ?>
                            <tr>
                                <td><code><?= e($s['nis']) ?></code></td>
                                <td><a href="<?= e(url('modules/siswa/detail.php?id=' . $s['id_siswa'])) ?>"><strong><?= e($s['nama_siswa']) ?></strong></a></td>
                                <td><?= e($s['tahun_masuk']) ?></td>
                                <td><span class="badge <?= e(badgeStatusSiswa($s['status_siswa'])) ?>"><?= e($s['status_siswa']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar Pengajaran (<?= count($pengajaranList) ?>)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengajaranList)): ?>
                        <tr><td colspan="3">Belum ada pengajaran di kelas ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pengajaranList as $p): ?>
                            <tr>
                                <td><code><?= e($p['kode_mapel']) ?></code></td>
                                <td><?= e($p['nama_mapel']) ?></td>
                                <td><?= e($p['nama_guru']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
