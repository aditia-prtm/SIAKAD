<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole(['admin', 'guru']);
$pageTitle = 'Statistik Nilai per Mapel';

$semester = (int) ($_GET['semester'] ?? DEFAULT_SEMESTER);
if (!in_array($semester, [1, 2], true)) {
    $semester = 1;
}

// Q05: Statistik nilai per mapel
$stmtStats = $pdo->prepare('
    SELECT m.kode_mapel, m.nama_mapel,
           COUNT(n.id_nilai)     AS jumlah_nilai,
           ROUND(AVG(n.skor), 2) AS rata_rata,
           MIN(n.skor)           AS terendah,
           MAX(n.skor)           AS tertinggi,
           SUM(n.skor)           AS total_skor
    FROM nilai n
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    JOIN mapel m      ON m.id_mapel      = p.id_mapel
    WHERE n.semester = ?
    GROUP BY m.id_mapel, m.kode_mapel, m.nama_mapel
    ORDER BY rata_rata DESC
');
$stmtStats->execute([$semester]);
$mapelStats = $stmtStats->fetchAll();

// Q06: Mapel dengan rata-rata >= 75 (GROUP BY + HAVING)
$stmtUnggul = $pdo->prepare('
    SELECT m.nama_mapel, ROUND(AVG(n.skor), 2) AS rata_rata
    FROM nilai n
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    JOIN mapel m      ON m.id_mapel      = p.id_mapel
    WHERE n.semester = ?
    GROUP BY m.id_mapel, m.nama_mapel
    HAVING AVG(n.skor) >= 75
    ORDER BY rata_rata DESC
');
$stmtUnggul->execute([$semester]);
$mapelUnggul = $stmtUnggul->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Statistik Nilai per Mapel (Q05 &amp; Q06)</h1>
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

<div class="card" style="margin-bottom: 1rem;">
    <h2 class="card-title">Agregasi Nilai Seluruh Mapel (Q05)</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Mata Pelajaran</th>
                    <th>Jumlah Nilai</th>
                    <th>Rata-rata</th>
                    <th>Terendah</th>
                    <th>Tertinggi</th>
                    <th>Total Skor</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mapelStats)): ?>
                    <tr><td colspan="7">Belum ada data nilai pada semester <?= e($semester) ?>.</td></tr>
                <?php else: ?>
                    <?php foreach ($mapelStats as $row): ?>
                        <tr>
                            <td><code><?= e($row['kode_mapel']) ?></code></td>
                            <td><strong><?= e($row['nama_mapel']) ?></strong></td>
                            <td><?= e($row['jumlah_nilai']) ?></td>
                            <td>
                                <span class="badge <?= (float) $row['rata_rata'] >= 75 ? 'badge-success' : 'badge-warning' ?>">
                                    <?= e($row['rata_rata']) ?>
                                </span>
                            </td>
                            <td><?= e($row['terendah']) ?></td>
                            <td><?= e($row['tertinggi']) ?></td>
                            <td><?= e(number_format((float) $row['total_skor'], 2)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Mapel dengan Rata-rata &ge; 75 (Q06 &mdash; HAVING)</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mata Pelajaran</th>
                    <th>Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mapelUnggul)): ?>
                    <tr><td colspan="2">Tidak ada mapel dengan rata-rata minimal 75.</td></tr>
                <?php else: ?>
                    <?php foreach ($mapelUnggul as $row): ?>
                        <tr>
                            <td><strong><?= e($row['nama_mapel']) ?></strong></td>
                            <td><span class="badge badge-success"><?= e($row['rata_rata']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
