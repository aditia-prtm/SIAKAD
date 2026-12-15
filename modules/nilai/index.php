<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireLogin();
$role = $user['role'];
$canEdit = in_array($role, ['admin', 'guru'], true);
$pageTitle = $role === 'siswa' ? 'Nilai Saya' : 'Data Nilai';

$q           = trim((string) ($_GET['q'] ?? ''));
$filterKelas = (int) ($_GET['kelas'] ?? 0);
$filterMapel = (int) ($_GET['mapel'] ?? 0);
$filterJenis = trim((string) ($_GET['jenis'] ?? ''));
$filterSem   = (int) ($_GET['semester'] ?? 0);
$viewAll     = (string) ($_GET['view'] ?? '') === 'all';

$hasSearchOrSubFilter = $q !== '' || $filterMapel > 0 || $filterJenis !== '' || $filterSem > 0 || $viewAll;
$hasDetailFilter = $hasSearchOrSubFilter;
$isKelasMapelStep = $canEdit && $filterKelas > 0 && !$hasSearchOrSubFilter;

$kelasOptions = $canEdit ? $pdo->query('SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas')->fetchAll() : [];
$mapelOptions = $canEdit ? $pdo->query('SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel')->fetchAll() : [];

$kelasSummary = [];
$kelasMapelList = [];
$selectedKelasName = '';
$nilaiList = [];
$siswaGrouped = [];
$siswaSem = 1;
$totalEntriAll = 0;

if ($role === 'siswa') {
    $siswaSem = in_array($filterSem, [1, 2], true) ? $filterSem : 1;
    $stmtS = $pdo->prepare("
        SELECT m.kode_mapel, m.nama_mapel, g.nama_guru,
               MAX(CASE WHEN n.jenis_penilaian = 'tugas' THEN n.skor END) AS tugas,
               MAX(CASE WHEN n.jenis_penilaian = 'UTS'   THEN n.skor END) AS uts,
               MAX(CASE WHEN n.jenis_penilaian = 'UAS'   THEN n.skor END) AS uas
        FROM nilai n
        JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
        JOIN mapel m      ON m.id_mapel      = p.id_mapel
        JOIN guru g       ON g.id_guru       = p.id_guru
        WHERE n.id_siswa = ? AND n.semester = ?
        GROUP BY m.id_mapel, m.kode_mapel, m.nama_mapel, g.nama_guru
        ORDER BY m.nama_mapel
    ");
    $stmtS->execute([(int) $user['profile_id'], $siswaSem]);
    $siswaGrouped = $stmtS->fetchAll();
} elseif ($filterKelas === 0 && !$hasSearchOrSubFilter) {
    // Level 1: Ringkasan per Kelas agar tidak langsung membanjiri layar
    $sqlKelas = '
        SELECT k.id_kelas, k.nama_kelas, k.tahun_ajaran,
               w.nama_guru AS wali_kelas,
               COUNT(DISTINCT p.id_mapel) AS jumlah_mapel,
               COUNT(n.id_nilai) AS jumlah_entri,
               ROUND(AVG(n.skor), 2) AS rata_rata
        FROM kelas k
        JOIN guru w ON w.id_guru = k.id_guru_wali
        LEFT JOIN pengajaran p ON p.id_kelas = k.id_kelas
    ';
    $kelasParams = [];
    if ($role === 'guru') {
        $sqlKelas .= ' AND p.id_guru = ?';
        $kelasParams[] = (int) $user['profile_id'];
    }
    $sqlKelas .= '
        LEFT JOIN nilai n ON n.id_pengajaran = p.id_pengajaran
        GROUP BY k.id_kelas, k.nama_kelas, k.tahun_ajaran, w.nama_guru
    ';
    if ($role === 'guru') {
        $sqlKelas .= ' HAVING COUNT(p.id_pengajaran) > 0';
    }
    $sqlKelas .= ' ORDER BY k.tahun_ajaran DESC, k.nama_kelas';

    $stmtK = $pdo->prepare($sqlKelas);
    $stmtK->execute($kelasParams);
    $kelasSummary = $stmtK->fetchAll();
    $totalEntriAll = array_sum(array_map(static fn($r) => (int) $r['jumlah_entri'], $kelasSummary));
} elseif ($isKelasMapelStep) {
    // Level 2: Daftar Mata Pelajaran di kelas terpilih
    $stmtKN = $pdo->prepare('SELECT nama_kelas FROM kelas WHERE id_kelas = ?');
    $stmtKN->execute([$filterKelas]);
    $selectedKelasName = (string) ($stmtKN->fetchColumn() ?: '');

    $sqlGroup = '
        SELECT m.id_mapel, m.kode_mapel, m.nama_mapel,
               g.nama_guru,
               COUNT(n.id_nilai) AS jumlah_entri,
               COUNT(DISTINCT n.id_siswa) AS jumlah_siswa,
               ROUND(AVG(n.skor), 2) AS rata_rata
        FROM pengajaran p
        JOIN mapel m ON m.id_mapel = p.id_mapel
        JOIN guru g  ON g.id_guru  = p.id_guru
        LEFT JOIN nilai n ON n.id_pengajaran = p.id_pengajaran
        WHERE p.id_kelas = ?
    ';
    $groupParams = [$filterKelas];
    if ($role === 'guru') {
        $sqlGroup .= ' AND p.id_guru = ?';
        $groupParams[] = (int) $user['profile_id'];
    }
    $sqlGroup .= '
        GROUP BY m.id_mapel, m.kode_mapel, m.nama_mapel, g.nama_guru
        ORDER BY m.nama_mapel
    ';
    $stmtG = $pdo->prepare($sqlGroup);
    $stmtG->execute($groupParams);
    $kelasMapelList = $stmtG->fetchAll();
} else {
    $sql = '
        SELECT n.id_nilai, n.jenis_penilaian, n.skor, n.semester,
               s.id_siswa, s.nis, s.nama_siswa,
               k.nama_kelas,
               m.kode_mapel, m.nama_mapel,
               g.nama_guru
        FROM nilai n
        JOIN siswa s      ON s.id_siswa      = n.id_siswa
        JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
        JOIN kelas k      ON k.id_kelas      = p.id_kelas
        JOIN mapel m      ON m.id_mapel      = p.id_mapel
        JOIN guru g       ON g.id_guru       = p.id_guru
        WHERE 1=1
    ';
    $params = [];

    if ($role === 'guru') {
        $sql .= ' AND p.id_guru = ?';
        $params[] = (int) $user['profile_id'];
    }

    if ($q !== '') {
        $sql .= ' AND (s.nis LIKE ? OR s.nama_siswa LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
    }

    if ($filterKelas > 0) {
        $sql .= ' AND p.id_kelas = ?';
        $params[] = $filterKelas;
    }

    if ($filterMapel > 0) {
        $sql .= ' AND p.id_mapel = ?';
        $params[] = $filterMapel;
    }

    if (in_array($filterJenis, ['tugas', 'UTS', 'UAS'], true)) {
        $sql .= ' AND n.jenis_penilaian = ?';
        $params[] = $filterJenis;
    }

    if (in_array($filterSem, [1, 2], true)) {
        $sql .= ' AND n.semester = ?';
        $params[] = $filterSem;
    }

    $sql .= ' ORDER BY n.semester, k.nama_kelas, s.nama_siswa, m.nama_mapel, FIELD(n.jenis_penilaian, "tugas", "UTS", "UAS")';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $nilaiList = $stmt->fetchAll();
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($pageTitle) ?></h1>
        <p class="page-subtitle">
            <?php if ($role === 'siswa'): ?>
                Rekap nilai Anda per mata pelajaran pada semester <?= e($siswaSem) ?>.
            <?php elseif ($isKelasMapelStep): ?>
                Daftar mata pelajaran di kelas <?= e($selectedKelasName ?: 'terpilih') ?>. Pilih mapel untuk melihat detail nilai.
            <?php elseif (!$hasSearchOrSubFilter): ?>
                Data nilai dikelompokkan per kelas. Pilih kelas untuk melihat daftar mata pelajaran.
            <?php else: ?>
                Menampilkan detail nilai sesuai filter yang dipilih.
            <?php endif; ?>
        </p>
    </div>
    <div class="actions">
        <?php if ($canEdit && ($isKelasMapelStep || $hasDetailFilter)): ?>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm btn-outline">&larr; Semua Kelas</a>
        <?php endif; ?>
        <?php if ($canEdit && $hasDetailFilter && $filterKelas > 0): ?>
            <a href="?kelas=<?= e($filterKelas) ?>" class="btn btn-sm btn-outline">&larr; Mapel Kelas Ini</a>
        <?php endif; ?>
        <?php if ($canEdit): ?>
            <a href="<?= e(url('modules/nilai/create.php')) ?>" class="btn btn-sm">+ Input Nilai</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($role === 'siswa'): ?>
    <div class="card">
        <div class="toolbar">
            <h2 class="card-title" style="margin-bottom: 0;">Semester <?= e($siswaSem) ?></h2>
            <div class="actions">
                <a href="?semester=1" class="btn btn-sm <?= $siswaSem === 1 ? '' : 'btn-outline' ?>">Semester 1</a>
                <a href="?semester=2" class="btn btn-sm <?= $siswaSem === 2 ? '' : 'btn-outline' ?>">Semester 2</a>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($siswaGrouped)): ?>
                        <tr><td colspan="6">Belum ada nilai pada semester <?= e($siswaSem) ?>.</td></tr>
                    <?php else: ?>
                        <?php foreach ($siswaGrouped as $row): ?>
                            <tr>
                                <td><code><?= e($row['kode_mapel']) ?></code></td>
                                <td><strong><?= e($row['nama_mapel']) ?></strong></td>
                                <td><?= e($row['nama_guru']) ?></td>
                                <td><?= $row['tugas'] !== null ? e(number_format((float) $row['tugas'], 2)) : '-' ?></td>
                                <td><?= $row['uts'] !== null ? e(number_format((float) $row['uts'], 2)) : '-' ?></td>
                                <td><?= $row['uas'] !== null ? e(number_format((float) $row['uas'], 2)) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php else: ?>
    <div class="card" style="margin-bottom: 1rem;">
        <form method="get" action="" class="search-form">
            <input type="text" name="q" class="form-control" style="width: 190px;" value="<?= e($q) ?>" placeholder="Cari NIS / nama siswa...">

            <select name="kelas" class="form-control" style="width: 145px;">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelasOptions as $k): ?>
                    <option value="<?= e($k['id_kelas']) ?>" <?= $filterKelas === (int) $k['id_kelas'] ? 'selected' : '' ?>>
                        <?= e($k['nama_kelas']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="mapel" class="form-control" style="width: 165px;">
                <option value="">Semua Mapel</option>
                <?php foreach ($mapelOptions as $m): ?>
                    <option value="<?= e($m['id_mapel']) ?>" <?= $filterMapel === (int) $m['id_mapel'] ? 'selected' : '' ?>>
                        <?= e($m['nama_mapel']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="jenis" class="form-control" style="width: 130px;">
                <option value="">Semua Jenis</option>
                <?php foreach (['tugas', 'UTS', 'UAS'] as $j): ?>
                    <option value="<?= e($j) ?>" <?= $filterJenis === $j ? 'selected' : '' ?>><?= e($j) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="semester" class="form-control" style="width: 130px;">
                <option value="">Semua Sem.</option>
                <option value="1" <?= $filterSem === 1 ? 'selected' : '' ?>>Semester 1</option>
                <option value="2" <?= $filterSem === 2 ? 'selected' : '' ?>>Semester 2</option>
            </select>

            <button type="submit" class="btn btn-sm">Tampilkan</button>
            <?php if ($isKelasMapelStep || $hasDetailFilter): ?>
                <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-sm btn-outline">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($filterKelas === 0 && !$hasSearchOrSubFilter): ?>
        <?php if (empty($kelasSummary)): ?>
            <div class="card">Belum ada data pengajaran atau nilai.</div>
        <?php else: ?>
            <div class="grid-2">
                <?php foreach ($kelasSummary as $k): ?>
                    <section class="card">
                        <div class="toolbar" style="margin-bottom: 0.65rem;">
                            <div>
                                <h2 class="card-title" style="margin-bottom: 0.1rem;">Kelas <?= e($k['nama_kelas']) ?></h2>
                                <span class="page-subtitle"><?= e($k['tahun_ajaran']) ?> &bull; Wali: <?= e($k['wali_kelas']) ?></span>
                            </div>
                            <a href="?kelas=<?= e($k['id_kelas']) ?>" class="btn btn-sm btn-outline">Lihat Mapel</a>
                        </div>
                        <div class="actions" style="align-items: center;">
                            <span class="badge <?= (int) $k['jumlah_mapel'] > 0 ? 'badge-info' : 'badge-secondary' ?>"><?= e($k['jumlah_mapel']) ?> mapel</span>
                            <span class="badge badge-secondary"><?= e($k['jumlah_entri']) ?> entri</span>
                            <?php if ($k['rata_rata'] !== null): ?>
                                <span class="badge <?= (float) $k['rata_rata'] >= 75 ? 'badge-success' : 'badge-warning' ?>">
                                    Rata-rata <?= e($k['rata_rata']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php elseif ($isKelasMapelStep): ?>
        <div class="card">
            <div class="toolbar">
                <div>
                    <h2 class="card-title" style="margin-bottom: 0.1rem;">Kelas <?= e($selectedKelasName ?: '-') ?></h2>
                    <span class="page-subtitle">Total: <strong><?= count($kelasMapelList) ?></strong> mata pelajaran</span>
                </div>
                <a href="?kelas=<?= e($filterKelas) ?>&amp;view=all" class="btn btn-sm btn-outline">Lihat Semua Entri</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengampu</th>
                            <th>Siswa Dinilai</th>
                            <th>Entri</th>
                            <th>Rata-rata</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kelasMapelList)): ?>
                            <tr><td colspan="7">Belum ada pengajaran atau nilai pada kelas ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($kelasMapelList as $item): ?>
                                <tr>
                                    <td><code><?= e($item['kode_mapel']) ?></code></td>
                                    <td><strong><?= e($item['nama_mapel']) ?></strong></td>
                                    <td><?= e($item['nama_guru']) ?></td>
                                    <td><?= e($item['jumlah_siswa']) ?> siswa</td>
                                    <td><?= e($item['jumlah_entri']) ?></td>
                                    <td>
                                        <?php if ($item['rata_rata'] !== null): ?>
                                            <span class="badge <?= (float) $item['rata_rata'] >= 75 ? 'badge-success' : 'badge-warning' ?>">
                                                <?= e($item['rata_rata']) ?>
                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?kelas=<?= e($filterKelas) ?>&amp;mapel=<?= e($item['id_mapel']) ?>" class="btn btn-sm btn-outline">Lihat Nilai</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php else: ?>
        <div class="card">
            <div class="toolbar">
                <h2 class="card-title" style="margin-bottom: 0;">Daftar Nilai Detail</h2>
                <span class="page-subtitle">Total: <strong><?= count($nilaiList) ?></strong> entri</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Sem</th>
                            <th>Kelas</th>
                            <th>Siswa</th>
                            <th>Mapel</th>
                            <?php if ($role !== 'guru'): ?>
                                <th>Guru</th>
                            <?php endif; ?>
                            <th>Jenis</th>
                            <th>Skor</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($nilaiList)): ?>
                            <tr><td colspan="8">Belum ada data nilai sesuai filter.</td></tr>
                        <?php else: ?>
                            <?php foreach ($nilaiList as $row): ?>
                                <tr>
                                    <td><?= e($row['semester']) ?></td>
                                    <td><?= e($row['nama_kelas']) ?></td>
                                    <td>
                                        <strong><?= e($row['nama_siswa']) ?></strong><br>
                                        <small class="page-subtitle"><?= e($row['nis']) ?></small>
                                    </td>
                                    <td><code><?= e($row['kode_mapel']) ?></code> <?= e($row['nama_mapel']) ?></td>
                                    <?php if ($role !== 'guru'): ?>
                                        <td><?= e($row['nama_guru']) ?></td>
                                    <?php endif; ?>
                                    <td><span class="badge badge-secondary"><?= e($row['jenis_penilaian']) ?></span></td>
                                    <td>
                                        <?php $skor = (float) $row['skor']; ?>
                                        <span class="badge <?= $skor >= 75 ? 'badge-success' : ($skor >= 65 ? 'badge-warning' : 'badge-danger') ?>">
                                            <?= e(number_format($skor, 2)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="<?= e(url('modules/nilai/edit.php?id=' . $row['id_nilai'])) ?>" class="btn btn-sm btn-outline">Edit</a>
                                            <form method="post" action="<?= e(url('modules/nilai/delete.php')) ?>" style="display:inline;">
                                                <input type="hidden" name="id_nilai" value="<?= e($row['id_nilai']) ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" data-confirm="Hapus nilai <?= e($row['jenis_penilaian']) ?> untuk <?= e($row['nama_siswa']) ?>?">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
