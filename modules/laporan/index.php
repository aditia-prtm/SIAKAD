<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole(['admin', 'guru']);
$pageTitle = 'Laporan & Rekapitulasi';

$summary = $pdo->query("
    SELECT
        (SELECT ROUND(AVG(skor), 2) FROM nilai WHERE semester = 1) AS avg_sem1,
        (SELECT ROUND(AVG(skor), 2) FROM nilai WHERE semester = 2) AS avg_sem2,
        (SELECT COUNT(DISTINCT id_siswa) FROM nilai WHERE jenis_penilaian = 'UAS' AND semester = 1 AND skor < 70) AS remedial_sem1,
        (SELECT COUNT(*) FROM kelas k WHERE NOT EXISTS (SELECT 1 FROM pengajaran p WHERE p.id_kelas = k.id_kelas)) AS kelas_kosong
")->fetch();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Laporan &amp; Rekapitulasi</h1>
        <p class="page-subtitle">Pusat analitik akademik berbasis query SQL SIAKAD (Q05&ndash;Q13).</p>
    </div>
</div>

<section class="stats-grid">
    <div class="card">
        <div class="stat-label">Rata-rata Nilai (Sem 1)</div>
        <div class="stat-value"><?= e($summary['avg_sem1'] ?? '0.00') ?></div>
    </div>
    <div class="card">
        <div class="stat-label">Rata-rata Nilai (Sem 2)</div>
        <div class="stat-value"><?= e($summary['avg_sem2'] ?? '0.00') ?></div>
    </div>
    <div class="card">
        <div class="stat-label">Kandidat Remedial (Sem 1)</div>
        <div class="stat-value"><?= e($summary['remedial_sem1']) ?></div>
        <div class="stat-meta">Siswa dengan UAS &lt; 70</div>
    </div>
    <div class="card">
        <div class="stat-label">Kelas Tanpa Pengajaran</div>
        <div class="stat-value"><?= e($summary['kelas_kosong']) ?></div>
    </div>
</section>

<section class="grid-2">
    <div class="card">
        <h2 class="card-title">1. Rekap Nilai Akhir &amp; Predikat</h2>
        <p class="page-subtitle" style="margin-bottom: 1rem;">
            Perhitungan nilai akhir berbobot (30% Tugas, 30% UTS, 40% UAS) beserta predikat A/B/C/D per siswa dan mata pelajaran (Q13).
        </p>
        <a href="<?= e(url('modules/laporan/nilai_akhir.php')) ?>" class="btn btn-sm">Buka Laporan Nilai Akhir</a>
    </div>

    <div class="card">
        <h2 class="card-title">2. Statistik Nilai per Mapel</h2>
        <p class="page-subtitle" style="margin-bottom: 1rem;">
            Agregasi jumlah nilai, rata-rata, nilai terendah, tertinggi, total skor (Q05), serta mapel dengan rata-rata &ge; 75 (Q06).
        </p>
        <a href="<?= e(url('modules/laporan/statistik_mapel.php')) ?>" class="btn btn-sm">Buka Statistik Mapel</a>
    </div>

    <div class="card">
        <h2 class="card-title">3. Rekap Kelas &amp; Peringkat Siswa</h2>
        <p class="page-subtitle" style="margin-bottom: 1rem;">
            Rata-rata nilai per kelas (Q09), Top 5 siswa berprestasi (Q08), dan daftar kelas yang belum memiliki pengajaran (Q12).
        </p>
        <a href="<?= e(url('modules/laporan/rekap_kelas.php')) ?>" class="btn btn-sm">Buka Rekap Kelas</a>
    </div>

    <div class="card">
        <h2 class="card-title">4. Remedial, Siswa Unggul &amp; Beban Guru</h2>
        <p class="page-subtitle" style="margin-bottom: 1rem;">
            Daftar kandidat remedial UAS &lt; 70 (Q11), siswa di atas rata-rata sekolah (Q10), dan beban mengajar guru (Q07).
        </p>
        <a href="<?= e(url('modules/laporan/remedial.php')) ?>" class="btn btn-sm">Buka Laporan Remedial</a>
    </div>
</section>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
