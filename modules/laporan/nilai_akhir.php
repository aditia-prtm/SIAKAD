<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireLogin();
$role = $user['role'];
$pageTitle = 'Laporan Nilai Akhir';

$semester    = (int) ($_GET['semester'] ?? DEFAULT_SEMESTER);
$filterKelas = $role === 'siswa' ? 0 : (int) ($_GET['kelas'] ?? 0);
if (!in_array($semester, [1, 2], true)) {
    $semester = 1;
}

$kelasOptions = $role !== 'siswa' ? $pdo->query('SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas')->fetchAll() : [];
$showGrouped = $role !== 'siswa' && $filterKelas === 0;
$kelasSummary = [];
$rows = [];

if ($showGrouped) {
    $sqlGroup = "
        SELECT t.id_kelas, t.nama_kelas, t.tahun_ajaran,
               COUNT(DISTINCT t.id_siswa) AS jumlah_siswa,
               COUNT(DISTINCT t.id_mapel) AS jumlah_mapel,
               ROUND(AVG(CASE WHEN t.tugas IS NOT NULL AND t.uts IS NOT NULL AND t.uas IS NOT NULL
                              THEN 0.30 * t.tugas + 0.30 * t.uts + 0.40 * t.uas END), 2) AS rata_rata_na
        FROM (
            SELECT s.id_siswa, k.id_kelas, k.nama_kelas, k.tahun_ajaran, m.id_mapel,
                   MAX(CASE WHEN n.jenis_penilaian = 'tugas' THEN n.skor END) AS tugas,
                   MAX(CASE WHEN n.jenis_penilaian = 'UTS'   THEN n.skor END) AS uts,
                   MAX(CASE WHEN n.jenis_penilaian = 'UAS'   THEN n.skor END) AS uas
            FROM nilai n
            JOIN siswa s      ON s.id_siswa      = n.id_siswa
            JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
            JOIN kelas k      ON k.id_kelas      = s.id_kelas
            JOIN mapel m      ON m.id_mapel      = p.id_mapel
            WHERE n.semester = ?
    ";
    $groupParams = [$semester];
    if ($role === 'guru') {
        $sqlGroup .= ' AND p.id_guru = ?';
        $groupParams[] = (int) $user['profile_id'];
    }
    $sqlGroup .= '
            GROUP BY s.id_siswa, k.id_kelas, k.nama_kelas, k.tahun_ajaran, m.id_mapel
        ) t
        GROUP BY t.id_kelas, t.nama_kelas, t.tahun_ajaran
        ORDER BY t.nama_kelas
    ';
    $stmtG = $pdo->prepare($sqlGroup);
    $stmtG->execute($groupParams);
    $kelasSummary = $stmtG->fetchAll();
} else {
    $sql = "
        SELECT t.nis, t.nama_siswa, t.nama_kelas, t.nama_mapel,
               t.tugas, t.uts, t.uas,
               ROUND(0.30 * t.tugas + 0.30 * t.uts + 0.40 * t.uas, 2) AS nilai_akhir
        FROM (
            SELECT s.id_siswa, s.nis, s.nama_siswa, k.id_kelas, k.nama_kelas, m.nama_mapel,
                   MAX(CASE WHEN n.jenis_penilaian = 'tugas' THEN n.skor END) AS tugas,
                   MAX(CASE WHEN n.jenis_penilaian = 'UTS'   THEN n.skor END) AS uts,
                   MAX(CASE WHEN n.jenis_penilaian = 'UAS'   THEN n.skor END) AS uas
            FROM nilai n
            JOIN siswa s      ON s.id_siswa      = n.id_siswa
            JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
            JOIN kelas k      ON k.id_kelas      = s.id_kelas
            JOIN mapel m      ON m.id_mapel      = p.id_mapel
            WHERE n.semester = ?
    ";
    $params = [$semester];

    if ($role === 'siswa') {
        $sql .= ' AND s.id_siswa = ?';
        $params[] = (int) $user['profile_id'];
    } elseif ($role === 'guru') {
        $sql .= ' AND p.id_guru = ?';
        $params[] = (int) $user['profile_id'];
    }

    if ($filterKelas > 0) {
        $sql .= ' AND k.id_kelas = ?';
        $params[] = $filterKelas;
    }

    $sql .= '
            GROUP BY s.id_siswa, s.nis, s.nama_siswa, k.id_kelas, k.nama_kelas, m.id_mapel, m.nama_mapel
        ) t
        ORDER BY t.nama_kelas, t.nama_siswa, t.nama_mapel
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Rekap Nilai Akhir (Q13)</h1>
        <p class="page-subtitle">
            Bobot: 30% Tugas + 30% UTS + 40% UAS &mdash; Semester <?= e($semester) ?>
            <?= $showGrouped ? ' &bull; Pilih kelas untuk melihat detail nilai akhir.' : '' ?>
        </p>
    </div>
    <div class="actions no-print">
        <?php if ($role !== 'siswa' && $filterKelas > 0): ?>
            <a href="<?= e(url('modules/laporan/nilai_akhir.php?semester=' . $semester)) ?>" class="btn btn-sm btn-outline">&larr; Semua Kelas</a>
        <?php endif; ?>
        <?php if (!$showGrouped): ?>
            <button type="button" class="btn btn-sm" onclick="window.print()">Cetak Laporan</button>
        <?php endif; ?>
        <?php if ($role !== 'siswa'): ?>
            <a href="<?= e(url('modules/laporan/index.php')) ?>" class="btn btn-sm btn-outline">Kembali</a>
        <?php endif; ?>
    </div>
</div>

<div class="card no-print" style="margin-bottom: 1rem;">
    <div class="toolbar" style="margin-bottom: 0;">
        <form method="get" action="" class="search-form">
            <select name="semester" class="form-control" style="width: 145px;">
                <option value="1" <?= $semester === 1 ? 'selected' : '' ?>>Semester 1</option>
                <option value="2" <?= $semester === 2 ? 'selected' : '' ?>>Semester 2</option>
            </select>

            <?php if ($role !== 'siswa'): ?>
                <select name="kelas" class="form-control" style="width: 165px;">
                    <option value="">Semua Kelas</option>
                    <?php foreach ($kelasOptions as $k): ?>
                        <option value="<?= e($k['id_kelas']) ?>" <?= $filterKelas === (int) $k['id_kelas'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <button type="submit" class="btn btn-sm">Tampilkan</button>
        </form>
        <span class="page-subtitle">
            <?= $showGrouped
                ? 'Total: <strong>' . count($kelasSummary) . '</strong> kelas'
                : 'Total: <strong>' . count($rows) . '</strong> baris' ?>
        </span>
    </div>
</div>

<?php if ($showGrouped): ?>
    <?php if (empty($kelasSummary)): ?>
        <div class="card">Belum ada data nilai untuk semester <?= e($semester) ?>.</div>
    <?php else: ?>
        <div class="grid-2">
            <?php foreach ($kelasSummary as $k): ?>
                <section class="card">
                    <div class="toolbar" style="margin-bottom: 0.65rem;">
                        <div>
                            <h2 class="card-title" style="margin-bottom: 0.1rem;">Kelas <?= e($k['nama_kelas']) ?></h2>
                            <span class="page-subtitle"><?= e($k['tahun_ajaran']) ?></span>
                        </div>
                        <a href="?semester=<?= e($semester) ?>&amp;kelas=<?= e($k['id_kelas']) ?>" class="btn btn-sm btn-outline">Lihat Detail</a>
                    </div>
                    <div class="actions" style="align-items: center;">
                        <span class="badge badge-info"><?= e($k['jumlah_siswa']) ?> siswa</span>
                        <span class="badge badge-secondary"><?= e($k['jumlah_mapel']) ?> mapel</span>
                        <?php if ($k['rata_rata_na'] !== null): ?>
                            <span class="badge <?= (float) $k['rata_rata_na'] >= 75 ? 'badge-success' : 'badge-warning' ?>">
                                Rata-rata <?= e($k['rata_rata_na']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
<div class="card">

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Tugas</th>
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Nilai Akhir</th>
                    <th>Predikat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="9">Belum ada data nilai untuk semester <?= e($semester) ?>.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $r): ?>
                        <?php
                        $lengkap = $r['tugas'] !== null && $r['uts'] !== null && $r['uas'] !== null;
                        $na = $lengkap ? (float) $r['nilai_akhir'] : null;
                        ?>
                        <tr>
                            <td><code><?= e($r['nis']) ?></code></td>
                            <td><strong><?= e($r['nama_siswa']) ?></strong></td>
                            <td><?= e($r['nama_kelas']) ?></td>
                            <td><?= e($r['nama_mapel']) ?></td>
                            <td><?= $r['tugas'] !== null ? e(number_format((float) $r['tugas'], 2)) : '-' ?></td>
                            <td><?= $r['uts'] !== null ? e(number_format((float) $r['uts'], 2)) : '-' ?></td>
                            <td><?= $r['uas'] !== null ? e(number_format((float) $r['uas'], 2)) : '-' ?></td>
                            <td><strong><?= $na !== null ? e(number_format($na, 2)) : '-' ?></strong></td>
                            <td>
                                <?php if ($na !== null): ?>
                                    <?php $pred = hitungPredikat($na); ?>
                                    <span class="badge <?= $pred === 'A' ? 'badge-success' : ($pred === 'B' ? 'badge-info' : ($pred === 'C' ? 'badge-warning' : 'badge-danger')) ?>">
                                        <?= e($pred) ?>
                                    </span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
