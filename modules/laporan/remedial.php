<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole(['admin', 'guru']);
$pageTitle = 'Remedial, Siswa Unggul & Beban Guru';

$semester = (int) ($_GET['semester'] ?? DEFAULT_SEMESTER);
if (!in_array($semester, [1, 2], true)) {
    $semester = 1;
}

// Rata-rata global semester terpilih
$stmtGlobal = $pdo->prepare('SELECT ROUND(AVG(skor), 2) FROM nilai WHERE semester = ?');
$stmtGlobal->execute([$semester]);
$rataGlobal = $stmtGlobal->fetchColumn();

// Q11: Kandidat remedial (UAS < 70)
$stmtRemedial = $pdo->prepare("
    SELECT s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas, m.nama_mapel, n.skor AS nilai_uas
    FROM nilai n
    JOIN siswa s      ON s.id_siswa      = n.id_siswa
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    JOIN kelas k      ON k.id_kelas      = s.id_kelas
    JOIN mapel m      ON m.id_mapel      = p.id_mapel
    WHERE n.jenis_penilaian = 'UAS'
      AND n.semester = ?
      AND n.skor < 70
    ORDER BY k.nama_kelas, s.nama_siswa, m.nama_mapel
");
$stmtRemedial->execute([$semester]);
$remedialList = $stmtRemedial->fetchAll();

// Q10: Siswa yang rata-ratanya di atas rata-rata seluruh siswa
$stmtUnggul = $pdo->prepare('
    SELECT s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas,
           ROUND(AVG(n.skor), 2) AS rata_rata
    FROM siswa s
    JOIN kelas k ON k.id_kelas = s.id_kelas
    JOIN nilai n ON n.id_siswa = s.id_siswa
    WHERE n.semester = ?
    GROUP BY s.id_siswa, s.nis, s.nama_siswa, k.nama_kelas
    HAVING AVG(n.skor) > (SELECT AVG(skor) FROM nilai WHERE semester = ?)
    ORDER BY rata_rata DESC
');
$stmtUnggul->execute([$semester, $semester]);
$unggulList = $stmtUnggul->fetchAll();

// Q07: Beban mengajar guru (>= 2 pengajaran)
$bebanGuru = $pdo->query('
    SELECT g.id_guru, g.nip, g.nama_guru, COUNT(p.id_pengajaran) AS jumlah_pengajaran
    FROM guru g
    JOIN pengajaran p ON p.id_guru = g.id_guru
    GROUP BY g.id_guru, g.nip, g.nama_guru
    HAVING COUNT(p.id_pengajaran) >= 2
    ORDER BY jumlah_pengajaran DESC, g.nama_guru
')->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Remedial, Siswa Unggul &amp; Beban Guru</h1>
        <p class="page-subtitle">Semester <?= e($semester) ?> &mdash; Rata-rata sekolah: <strong><?= e($rataGlobal ?? '0.00') ?></strong></p>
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
    <h2 class="card-title">Kandidat Remedial UAS &lt; 70 (Q11)</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Nilai UAS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($remedialList)): ?>
                    <tr><td colspan="5">Tidak ada siswa yang perlu remedial pada semester <?= e($semester) ?>.</td></tr>
                <?php else: ?>
                    <?php foreach ($remedialList as $row): ?>
                        <tr>
                            <td><code><?= e($row['nis']) ?></code></td>
                            <td><a href="<?= e(url('modules/siswa/detail.php?id=' . $row['id_siswa'])) ?>"><strong><?= e($row['nama_siswa']) ?></strong></a></td>
                            <td><?= e($row['nama_kelas']) ?></td>
                            <td><?= e($row['nama_mapel']) ?></td>
                            <td><span class="badge badge-danger"><?= e($row['nilai_uas']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2 class="card-title">Siswa di Atas Rata-rata Sekolah (Q10)</h2>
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
                    <?php if (empty($unggulList)): ?>
                        <tr><td colspan="4">Belum ada data pada semester <?= e($semester) ?>.</td></tr>
                    <?php else: ?>
                        <?php foreach ($unggulList as $row): ?>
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
    </div>

    <div class="card">
        <h2 class="card-title">Beban Mengajar Guru &ge; 2 Pengajaran (Q07)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Jumlah Pengajaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bebanGuru)): ?>
                        <tr><td colspan="3">Belum ada guru dengan minimal 2 pengajaran.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bebanGuru as $row): ?>
                            <tr>
                                <td><code><?= e($row['nip']) ?></code></td>
                                <td><strong><?= e($row['nama_guru']) ?></strong></td>
                                <td><span class="badge badge-info"><?= e($row['jumlah_pengajaran']) ?> kelas/mapel</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
