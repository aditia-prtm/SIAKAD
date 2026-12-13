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
            (SELECT COUNT(*) FROM siswa) AS total_siswa,
            (SELECT COUNT(*) FROM siswa WHERE status_siswa = 'aktif') AS siswa_aktif,
            (SELECT COUNT(*) FROM guru) AS total_guru,
            (SELECT COUNT(*) FROM kelas) AS total_kelas,
            (SELECT COUNT(*) FROM mapel) AS total_mapel,
            (SELECT COUNT(*) FROM pengajaran) AS total_pengajaran,
            (SELECT COUNT(*) FROM nilai) AS total_nilai,
            (SELECT ROUND(AVG(skor), 2) FROM nilai WHERE semester = 1) AS rata_rata_sem1
    ")->fetch();

    $kelasList = $pdo->query("
        SELECT k.id_kelas, k.nama_kelas, k.tahun_ajaran,
               g.nama_guru AS wali_kelas,
               COUNT(s.id_siswa) AS jumlah_siswa
        FROM kelas k
        JOIN guru g ON g.id_guru = k.id_guru_wali
        LEFT JOIN siswa s ON s.id_kelas = k.id_kelas
        GROUP BY k.id_kelas, k.nama_kelas, k.tahun_ajaran, g.nama_guru
        ORDER BY k.id_kelas
        LIMIT 6
    ")->fetchAll();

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
        SELECT p.id_pengajaran, m.kode_mapel, m.nama_mapel, k.nama_kelas, k.tahun_ajaran
        FROM pengajaran p
        JOIN mapel m ON m.id_mapel = p.id_mapel
        JOIN kelas k ON k.id_kelas = p.id_kelas
        WHERE p.id_guru = ?
        ORDER BY k.nama_kelas, m.nama_mapel
    ");
    $stmt->execute([$user['profile_id']]);
    $pengajaranGuru = $stmt->fetchAll();

    $stmtWali = $pdo->prepare('SELECT nama_kelas, tahun_ajaran FROM kelas WHERE id_guru_wali = ?');
    $stmtWali->execute([$user['profile_id']]);
    $kelasWali = $stmtWali->fetchAll();
} else {
    $stmt = $pdo->prepare("
        SELECT m.nama_mapel, n.jenis_penilaian, n.skor, n.semester
        FROM nilai n
        JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
        JOIN mapel m ON m.id_mapel = p.id_mapel
        WHERE n.id_siswa = ? AND n.semester = 1
        ORDER BY m.nama_mapel, n.jenis_penilaian
    ");
    $stmt->execute([$user['profile_id']]);
    $nilaiSiswa = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard <?= e(ucfirst($role)) ?></h1>
        <p class="page-subtitle">
            Halo, <strong><?= e($user['display_name']) ?></strong>
            <?php if ($role === 'siswa' && !empty($user['nama_kelas'])): ?>
                &mdash; Kelas <?= e($user['nama_kelas']) ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="quick-links no-print">
        <?php if ($role === 'admin'): ?>
            <a href="<?= e(url('modules/siswa/index.php')) ?>" class="btn btn-sm">Data Siswa</a>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm btn-outline">Kelola Nilai</a>
            <a href="<?= e(url('modules/laporan/index.php')) ?>" class="btn btn-sm btn-outline">Laporan</a>
        <?php elseif ($role === 'guru'): ?>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm">Input / Kelola Nilai</a>
            <a href="<?= e(url('modules/laporan/index.php')) ?>" class="btn btn-sm btn-outline">Laporan</a>
        <?php else: ?>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm">Lihat Semua Nilai</a>
            <a href="<?= e(url('modules/laporan/nilai_akhir.php')) ?>" class="btn btn-sm btn-outline">Nilai Akhir</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($role === 'admin'): ?>
    <section class="stats-grid" aria-label="Statistik Utama">
        <div class="card">
            <div class="stat-label">Total Siswa</div>
            <div class="stat-value"><?= e($stats['total_siswa']) ?></div>
            <div class="stat-meta"><?= e($stats['siswa_aktif']) ?> siswa berstatus aktif</div>
        </div>
        <div class="card">
            <div class="stat-label">Total Guru</div>
            <div class="stat-value"><?= e($stats['total_guru']) ?></div>
            <div class="stat-meta"><?= e($stats['total_pengajaran']) ?> penugasan mengajar</div>
        </div>
        <div class="card">
            <div class="stat-label">Total Kelas</div>
            <div class="stat-value"><?= e($stats['total_kelas']) ?></div>
            <div class="stat-meta"><?= e($stats['total_mapel']) ?> mata pelajaran</div>
        </div>
        <div class="card">
            <div class="stat-label">Rata-rata Nilai (Sem 1)</div>
            <div class="stat-value"><?= e($stats['rata_rata_sem1'] ?? '0.00') ?></div>
            <div class="stat-meta">Dari <?= e($stats['total_nilai']) ?> entri nilai</div>
        </div>
    </section>

    <section class="grid-2">
        <div class="card">
            <h2 class="card-title">Ringkasan Kelas &amp; Wali Kelas</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th>Wali Kelas</th>
                            <th>Siswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kelasList)): ?>
                            <tr><td colspan="4">Belum ada data kelas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($kelasList as $row): ?>
                                <tr>
                                    <td><strong><?= e($row['nama_kelas']) ?></strong></td>
                                    <td><?= e($row['tahun_ajaran']) ?></td>
                                    <td><?= e($row['wali_kelas']) ?></td>
                                    <td><?= e($row['jumlah_siswa']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Top 5 Siswa (Rata-rata Semester 1)</h2>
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
                                    <td><?= e($row['nis']) ?></td>
                                    <td><strong><?= e($row['nama_siswa']) ?></strong></td>
                                    <td><?= e($row['nama_kelas']) ?></td>
                                    <td><span class="badge badge-success"><?= e($row['rata_rata']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

<?php elseif ($role === 'guru'): ?>
    <section class="grid-2">
        <div class="card">
            <h2 class="card-title">Pengajaran yang Diampu</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Tahun Ajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pengajaranGuru)): ?>
                            <tr><td colspan="4">Belum ada penugasan mengajar.</td></tr>
                        <?php else: ?>
                            <?php foreach ($pengajaranGuru as $row): ?>
                                <tr>
                                    <td><code><?= e($row['kode_mapel']) ?></code></td>
                                    <td><strong><?= e($row['nama_mapel']) ?></strong></td>
                                    <td><?= e($row['nama_kelas']) ?></td>
                                    <td><?= e($row['tahun_ajaran']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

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
                            <tr><td colspan="2">Anda tidak menjadi wali kelas saat ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($kelasWali as $row): ?>
                                <tr>
                                    <td><strong><?= e($row['nama_kelas']) ?></strong></td>
                                    <td><?= e($row['tahun_ajaran']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

<?php else: ?>
    <div class="card">
        <h2 class="card-title">Rekap Nilai Semester 1</h2>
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
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
