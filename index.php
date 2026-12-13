<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Dashboard';

// Statistik ringkasan dari database siakad_sekolah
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

// Ringkasan kelas, wali kelas, dan jumlah siswa (Q02)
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

// Peringkat 5 siswa rata-rata tertinggi semester 1 (Q08)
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

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard SIAKAD</h1>
        <p class="page-subtitle">Ringkasan data akademik sekolah dari basis data <code>siakad_sekolah</code>.</p>
    </div>
    <div class="quick-links no-print">
        <a href="<?= e(url('modules/siswa/index.php')) ?>" class="btn btn-sm">Data Siswa</a>
        <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm btn-outline">Kelola Nilai</a>
        <a href="<?= e(url('modules/laporan/index.php')) ?>" class="btn btn-sm btn-outline">Laporan</a>
    </div>
</div>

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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
