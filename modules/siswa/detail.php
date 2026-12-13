<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireRole(['admin', 'guru']);
$isAdmin = $user['role'] === 'admin';
$pageTitle = 'Detail Siswa';

$idSiswa = (int) ($_GET['id'] ?? 0);
$semester = (int) ($_GET['semester'] ?? DEFAULT_SEMESTER);
if (!in_array($semester, [1, 2], true)) {
    $semester = 1;
}

$stmt = $pdo->prepare('
    SELECT s.id_siswa, s.nis, s.nama_siswa, s.tahun_masuk, s.status_siswa,
           k.id_kelas, k.nama_kelas, k.tahun_ajaran,
           g.nama_guru AS wali_kelas, u.username
    FROM siswa s
    JOIN kelas k ON k.id_kelas = s.id_kelas
    JOIN guru g ON g.id_guru = k.id_guru_wali
    JOIN users u ON u.id_user = s.id_user
    WHERE s.id_siswa = ?
    LIMIT 1
');
$stmt->execute([$idSiswa]);
$siswa = $stmt->fetch();

if (!$siswa) {
    setFlash('danger', 'Data siswa tidak ditemukan.');
    redirect($isAdmin ? 'modules/siswa/index.php' : 'index.php');
}

// Rekap nilai per mapel & semester (Q01 + pivot nilai akhir Q13)
$stmtNilai = $pdo->prepare("
    SELECT m.kode_mapel, m.nama_mapel, g.nama_guru,
           MAX(CASE WHEN n.jenis_penilaian = 'tugas' THEN n.skor END) AS tugas,
           MAX(CASE WHEN n.jenis_penilaian = 'UTS'   THEN n.skor END) AS uts,
           MAX(CASE WHEN n.jenis_penilaian = 'UAS'   THEN n.skor END) AS uas
    FROM nilai n
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    JOIN mapel m      ON m.id_mapel = p.id_mapel
    JOIN guru g       ON g.id_guru  = p.id_guru
    WHERE n.id_siswa = ? AND n.semester = ?
    GROUP BY m.id_mapel, m.kode_mapel, m.nama_mapel, g.nama_guru
    ORDER BY m.nama_mapel
");
$stmtNilai->execute([$idSiswa, $semester]);
$nilaiList = $stmtNilai->fetchAll();

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($siswa['nama_siswa']) ?></h1>
        <p class="page-subtitle">NIS: <code><?= e($siswa['nis']) ?></code> &mdash; Kelas <?= e($siswa['nama_kelas']) ?></p>
    </div>
    <div class="actions">
        <?php if ($isAdmin): ?>
            <a href="<?= e(url('modules/siswa/edit.php?id=' . $siswa['id_siswa'])) ?>" class="btn btn-sm">Edit</a>
            <a href="<?= e(url('modules/siswa/index.php')) ?>" class="btn btn-sm btn-outline">Kembali</a>
        <?php else: ?>
            <a href="<?= e(url('modules/kelas/detail.php?id=' . $siswa['id_kelas'])) ?>" class="btn btn-sm btn-outline">Kembali ke Kelas</a>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <h2 class="card-title">Profil Siswa</h2>
    <dl class="detail-list">
        <dt>NIS</dt>
        <dd><code><?= e($siswa['nis']) ?></code></dd>
        <dt>Nama Siswa</dt>
        <dd><?= e($siswa['nama_siswa']) ?></dd>
        <dt>Kelas</dt>
        <dd><?= e($siswa['nama_kelas']) ?> (<?= e($siswa['tahun_ajaran']) ?>)</dd>
        <dt>Wali Kelas</dt>
        <dd><?= e($siswa['wali_kelas']) ?></dd>
        <dt>Tahun Masuk</dt>
        <dd><?= e($siswa['tahun_masuk']) ?></dd>
        <dt>Status</dt>
        <dd><span class="badge <?= e(badgeStatusSiswa($siswa['status_siswa'])) ?>"><?= e($siswa['status_siswa']) ?></span></dd>
        <dt>Username</dt>
        <dd><?= e($siswa['username']) ?></dd>
    </dl>
</div>

<div class="card">
    <div class="toolbar">
        <h2 class="card-title" style="margin-bottom: 0;">Rekap Nilai Semester <?= e($semester) ?></h2>
        <div class="actions">
            <a href="?id=<?= e($siswa['id_siswa']) ?>&semester=1" class="btn btn-sm <?= $semester === 1 ? '' : 'btn-outline' ?>">Semester 1</a>
            <a href="?id=<?= e($siswa['id_siswa']) ?>&semester=2" class="btn btn-sm <?= $semester === 2 ? '' : 'btn-outline' ?>">Semester 2</a>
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
                    <th>Nilai Akhir</th>
                    <th>Predikat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($nilaiList)): ?>
                    <tr><td colspan="8">Belum ada nilai untuk semester <?= e($semester) ?>.</td></tr>
                <?php else: ?>
                    <?php foreach ($nilaiList as $n): ?>
                        <?php
                        $tugas = $n['tugas'] !== null ? (float) $n['tugas'] : null;
                        $uts   = $n['uts'] !== null ? (float) $n['uts'] : null;
                        $uas   = $n['uas'] !== null ? (float) $n['uas'] : null;
                        $lengkap = $tugas !== null && $uts !== null && $uas !== null;
                        $nilaiAkhir = $lengkap ? round(BOBOT_TUGAS * $tugas + BOBOT_UTS * $uts + BOBOT_UAS * $uas, 2) : null;
                        ?>
                        <tr>
                            <td><code><?= e($n['kode_mapel']) ?></code></td>
                            <td><strong><?= e($n['nama_mapel']) ?></strong></td>
                            <td><?= e($n['nama_guru']) ?></td>
                            <td><?= $tugas !== null ? e(number_format($tugas, 2)) : '-' ?></td>
                            <td><?= $uts !== null ? e(number_format($uts, 2)) : '-' ?></td>
                            <td><?= $uas !== null ? e(number_format($uas, 2)) : '-' ?></td>
                            <td><?= $nilaiAkhir !== null ? e(number_format($nilaiAkhir, 2)) : '-' ?></td>
                            <td>
                                <?php if ($nilaiAkhir !== null): ?>
                                    <span class="badge badge-info"><?= e(hitungPredikat($nilaiAkhir)) ?></span>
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

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
