<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$user = requireLogin();
$role = $user['role'];
$pageTitle = 'Dashboard';

if ($role === 'admin') {
    $stats = $pdo->query("
        SELECT
            (SELECT COUNT(*) FROM siswa WHERE status_siswa = 'aktif') AS siswa_aktif,
            (SELECT COUNT(*) FROM guru) AS total_guru,
            (SELECT COUNT(*) FROM kelas) AS total_kelas,
            (SELECT ROUND(AVG(skor), 2) FROM nilai WHERE semester = 1) AS rata_rata_sem1
    ")->fetch();

    $topSiswa = $pdo->query("
        SELECT s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas,
               ROUND(AVG(n.skor), 2) AS rata_rata
        FROM siswa s
        JOIN kelas k ON k.id_kelas = s.id_kelas
        JOIN nilai n ON n.id_siswa = s.id_siswa
        WHERE n.semester = 1
        GROUP BY s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas
        ORDER BY rata_rata DESC
        LIMIT 5
    ")->fetchAll();
} elseif ($role === 'guru') {
    $stmt = $pdo->prepare("
        SELECT p.id_pengajaran, m.kode_mapel, m.nama_mapel, k.id_kelas, k.nama_kelas
        FROM pengajaran p
        JOIN mapel m ON m.id_mapel = p.id_mapel
        JOIN kelas k ON k.id_kelas = p.id_kelas
        WHERE p.id_guru = ?
        ORDER BY k.nama_kelas, m.nama_mapel
    ");
    $stmt->execute([$user['profile_id']]);
    $pengajaranGuru = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("
        SELECT m.nama_mapel, n.jenis_penilaian, n.skor
        FROM nilai n
        JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
        JOIN mapel m ON m.id_mapel = p.id_mapel
        WHERE n.id_siswa = ? AND n.semester = 1
        ORDER BY m.nama_mapel, n.jenis_penilaian
        LIMIT 8
    ");
    $stmt->execute([$user['profile_id']]);
    $nilaiSiswa = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">
            Halo, <strong><?= e($user['display_name']) ?></strong>
            <?php if ($role === 'siswa' && !empty($user['nama_kelas'])): ?>
                &mdash; Kelas <?= e($user['nama_kelas']) ?>
            <?php endif; ?>
        </p>
    </div>
</div>

<?php if ($role === 'admin'): ?>
    <section class="stats-grid" aria-label="Ringkasan Sekolah">
        <div class="card">
            <div class="stat-label">Siswa Aktif</div>
            <div class="stat-value"><?= e($stats['siswa_aktif']) ?></div>
        </div>
        <div class="card">
            <div class="stat-label">Total Guru</div>
            <div class="stat-value"><?= e($stats['total_guru']) ?></div>
        </div>
        <div class="card">
            <div class="stat-label">Total Kelas</div>
            <div class="stat-value"><?= e($stats['total_kelas']) ?></div>
        </div>
        <div class="card">
            <div class="stat-label">Rata-rata Nilai (Sem 1)</div>
            <div class="stat-value"><?= e($stats['rata_rata_sem1'] ?? '0.00') ?></div>
        </div>
    </section>

    <section class="card">
        <div class="toolbar">
            <h2 class="card-title" style="margin-bottom: 0;">Top 5 Siswa (Semester 1)</h2>
            <a href="<?= e(url('modules/laporan/rekap_kelas.php')) ?>" class="btn btn-sm btn-outline">Lihat Rekap Lengkap</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topSiswa)): ?>
                        <tr><td colspan="4">Belum ada data nilai semester 1.</td></tr>
                    <?php else: ?>
                        <?php foreach ($topSiswa as $row): ?>
                            <tr>
                                <td><code><?= e($row['nis']) ?></code></td>
                                <td><a href="<?= e(url('modules/siswa/detail.php?id=' . $row['id_siswa'])) ?>"><strong><?= e($row['nama_siswa']) ?></strong></a></td>
                                <td><?= e($row['nama_kelas']) ?></td>
                                <td><span class="badge badge-success"><?= e($row['rata_rata']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

<?php elseif ($role === 'guru'): ?>
    <section class="card">
        <div class="toolbar">
            <h2 class="card-title" style="margin-bottom: 0;">Pengajaran yang Anda Ampu</h2>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm">Kelola Nilai</a>
        </div>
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
                    <?php if (empty($pengajaranGuru)): ?>
                        <tr><td colspan="3">Belum ada penugasan mengajar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pengajaranGuru as $row): ?>
                            <tr>
                                <td><code><?= e($row['kode_mapel']) ?></code></td>
                                <td><strong><?= e($row['nama_mapel']) ?></strong></td>
                                <td><a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>"><?= e($row['nama_kelas']) ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

<?php else: ?>
    <section class="card">
        <div class="toolbar">
            <h2 class="card-title" style="margin-bottom: 0;">Nilai Terbaru (Semester 1)</h2>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm btn-outline">Lihat Semua Nilai</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Penilaian</th>
                        <th>Skor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($nilaiSiswa)): ?>
                        <tr><td colspan="3">Belum ada nilai semester 1.</td></tr>
                    <?php else: ?>
                        <?php foreach ($nilaiSiswa as $row): ?>
                            <tr>
                                <td><strong><?= e($row['nama_mapel']) ?></strong></td>
                                <td><?= e($row['jenis_penilaian']) ?></td>
                                <td><span class="badge badge-info"><?= e($row['skor']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
