<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole(['admin', 'guru']);
$pageTitle = 'Rekap Kelas & Peringkat';

$semester = (int) ($_GET['semester'] ?? DEFAULT_SEMESTER);
if (!in_array($semester, [1, 2], true)) {
    $semester = 1;
}

// Q09: Rata-rata nilai per kelas
$stmtKelas = $pdo->prepare('
    SELECT k.id_kelas, k.nama_kelas,
           COUNT(DISTINCT s.id_siswa) AS jumlah_siswa,
           ROUND(AVG(n.skor), 2)       AS rata_rata_kelas
    FROM kelas k
    JOIN siswa s ON s.id_kelas = k.id_kelas
    JOIN nilai n ON n.id_siswa = s.id_siswa
    WHERE n.semester = ?
    GROUP BY k.id_kelas, k.nama_kelas
    ORDER BY rata_rata_kelas DESC
');
$stmtKelas->execute([$semester]);
$rekapKelas = $stmtKelas->fetchAll();

// Q08: Peringkat 5 siswa rata-rata tertinggi
$stmtTop = $pdo->prepare('
    SELECT s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas,
           ROUND(AVG(n.skor), 2) AS rata_rata
    FROM siswa s
    JOIN kelas k ON k.id_kelas = s.id_kelas
    JOIN nilai n ON n.id_siswa = s.id_siswa
    WHERE n.semester = ?
    GROUP BY s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas
    ORDER BY rata_rata DESC
    LIMIT 5
');
$stmtTop->execute([$semester]);
$topSiswa = $stmtTop->fetchAll();

// Q12: Kelas yang belum memiliki pengajaran (NOT EXISTS)
$kelasKosong = $pdo->query('
    SELECT k.id_kelas, k.nama_kelas, k.tahun_ajaran, g.nama_guru AS wali_kelas
    FROM kelas k
    JOIN guru g ON g.id_guru = k.id_guru_wali
    WHERE NOT EXISTS (
        SELECT 1 FROM pengajaran p WHERE p.id_kelas = k.id_kelas
    )
    ORDER BY k.nama_kelas
')->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Rekap Kelas &amp; Peringkat (Q08, Q09, Q12)</h1>
        <p class="page-subtitle">Semester <?= e($semester) ?></p>
    </div>
    <div class="actions no-print">
        <button type="button" class="btn btn-sm" onclick="window.print()">Cetak</button>
        <a href="<?= e(url('modules/laporan/index.php')) ?>" class="btn btn-sm btn-outline">Kembali</a>
    </div>
</div>

<div class="card no-print" style="margin-bottom: 1rem;">
    <form method="get" action="" class="search-form">
        <select name="semester" class="form-control" style="width: 150px;">
            <option value="1" <?= $semester === 1 ? 'selected' : '' ?>>Semester 1</option>
            <option value="2" <?= $semester === 2 ? 'selected' : '' ?>>Semester 2</option>
        </select>
        <button type="submit" class="btn btn-sm">Tampilkan</button>
    </form>
</div>

<div class="grid-2" style="margin-bottom: 1rem;">
    <div class="card">
        <h2 class="card-title">Rata-rata Nilai per Kelas (Q09)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kelas</th>
                        <th>Siswa Dinilai</th>
                        <th>Rata-rata Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekapKelas)): ?>
                        <tr><td colspan="3">Belum ada data nilai pada semester <?= e($semester) ?>.</td></tr>
                    <?php else: ?>
                        <?php foreach ($rekapKelas as $row): ?>
                            <tr>
                                <td><a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>"><strong><?= e($row['nama_kelas']) ?></strong></a></td>
                                <td><?= e($row['jumlah_siswa']) ?></td>
                                <td><span class="badge badge-info"><?= e($row['rata_rata_kelas']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Peringkat 5 Siswa Tertinggi (Q08)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topSiswa)): ?>
                        <tr><td colspan="5">Belum ada data nilai pada semester <?= e($semester) ?>.</td></tr>
                    <?php else: ?>
                        <?php foreach ($topSiswa as $idx => $row): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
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
    </div>
</div>

<div class="card">
    <h2 class="card-title">Kelas yang Belum Memiliki Pengajaran (Q12 &mdash; NOT EXISTS)</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Wali Kelas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kelasKosong)): ?>
                    <tr><td colspan="3">Semua kelas sudah memiliki pengajaran.</td></tr>
                <?php else: ?>
                    <?php foreach ($kelasKosong as $row): ?>
                        <tr>
                            <td><a href="<?= e(url('modules/kelas/detail.php?id=' . $row['id_kelas'])) ?>"><strong><?= e($row['nama_kelas']) ?></strong></a></td>
                            <td><?= e($row['tahun_ajaran']) ?></td>
                            <td><?= e($row['wali_kelas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
