<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireRole(['admin', 'guru']);
$role = $user['role'];
$pageTitle = 'Input Nilai';

// Ambil daftar pengajaran sesuai role
if ($role === 'guru') {
    $stmtP = $pdo->prepare('
        SELECT p.id_pengajaran, p.id_kelas, k.nama_kelas, m.nama_mapel, g.nama_guru
        FROM pengajaran p
        JOIN kelas k ON k.id_kelas = p.id_kelas
        JOIN mapel m ON m.id_mapel = p.id_mapel
        JOIN guru g  ON g.id_guru  = p.id_guru
        WHERE p.id_guru = ?
        ORDER BY k.nama_kelas, m.nama_mapel
    ');
    $stmtP->execute([(int) $user['profile_id']]);
    $pengajaranList = $stmtP->fetchAll();
} else {
    $pengajaranList = $pdo->query('
        SELECT p.id_pengajaran, p.id_kelas, k.nama_kelas, m.nama_mapel, g.nama_guru
        FROM pengajaran p
        JOIN kelas k ON k.id_kelas = p.id_kelas
        JOIN mapel m ON m.id_mapel = p.id_mapel
        JOIN guru g  ON g.id_guru  = p.id_guru
        ORDER BY k.nama_kelas, m.nama_mapel
    ')->fetchAll();
}

$siswaList = $pdo->query('
    SELECT s.id_siswa, s.nis, s.nama_siswa, s.id_kelas, k.nama_kelas
    FROM siswa s
    JOIN kelas k ON k.id_kelas = s.id_kelas
    ORDER BY k.nama_kelas, s.nama_siswa
')->fetchAll();

$idPengajaran = 0;
$idSiswa = 0;
$jenis = 'tugas';
$semester = 1;
$skor = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPengajaran = (int) ($_POST['id_pengajaran'] ?? 0);
    $idSiswa      = (int) ($_POST['id_siswa'] ?? 0);
    $jenis        = trim((string) ($_POST['jenis_penilaian'] ?? ''));
    $semester     = (int) ($_POST['semester'] ?? 0);
    $skorRaw      = trim((string) ($_POST['skor'] ?? ''));

    if ($idPengajaran <= 0 || $idSiswa <= 0 || $skorRaw === '') {
        $error = 'Pengajaran, siswa, dan skor wajib diisi.';
    } elseif (!in_array($jenis, ['tugas', 'UTS', 'UAS'], true)) {
        $error = 'Jenis penilaian harus tugas, UTS, atau UAS.';
    } elseif (!in_array($semester, [1, 2], true)) {
        $error = 'Semester harus 1 atau 2.';
    } elseif (!is_numeric($skorRaw) || (float) $skorRaw < 0 || (float) $skorRaw > 100) {
        $error = 'Skor harus berupa angka antara 0 sampai 100.';
    } else {
        // Cek pengajaran & kepemilikan guru (jika login sebagai guru)
        $stmtCekP = $pdo->prepare('SELECT id_kelas, id_guru FROM pengajaran WHERE id_pengajaran = ? LIMIT 1');
        $stmtCekP->execute([$idPengajaran]);
        $pRow = $stmtCekP->fetch();

        $stmtCekS = $pdo->prepare('SELECT id_kelas FROM siswa WHERE id_siswa = ? LIMIT 1');
        $stmtCekS->execute([$idSiswa]);
        $sRow = $stmtCekS->fetch();

        if (!$pRow || !$sRow) {
            $error = 'Pengajaran atau siswa tidak ditemukan.';
        } elseif ($role === 'guru' && (int) $pRow['id_guru'] !== (int) $user['profile_id']) {
            $error = 'Anda hanya boleh menginput nilai pada pengajaran yang Anda ampu.';
        } elseif ((int) $pRow['id_kelas'] !== (int) $sRow['id_kelas']) {
            // Aturan integritas Q14a: kelas siswa harus sama dengan kelas pengajaran
            $error = 'Kelas siswa tidak sesuai dengan kelas pada pengajaran yang dipilih.';
        } else {
            try {
                $ins = $pdo->prepare('
                    INSERT INTO nilai (id_siswa, id_pengajaran, jenis_penilaian, skor, semester)
                    VALUES (?, ?, ?, ?, ?)
                ');
                $ins->execute([$idSiswa, $idPengajaran, $jenis, round((float) $skorRaw, 2), $semester]);

                setFlash('success', 'Nilai berhasil disimpan.');
                redirect('modules/nilai/index.php');
            } catch (PDOException $e) {
                $error = friendlyDbError($e, 'Gagal menyimpan nilai.');
            }
        }
    }
}

require_once dirname(__DIR__, 2) . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Input Nilai</h1>
        <p class="page-subtitle">Pastikan siswa berasal dari kelas yang sama dengan pengajaran.</p>
    </div>
    <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="id_pengajaran" class="form-label">Pengajaran (Kelas &amp; Mapel)</label>
            <select id="id_pengajaran" name="id_pengajaran" class="form-control" required>
                <option value="">-- Pilih Pengajaran --</option>
                <?php foreach ($pengajaranList as $p): ?>
                    <option
                        value="<?= e($p['id_pengajaran']) ?>"
                        data-kelas="<?= e($p['id_kelas']) ?>"
                        <?= $idPengajaran === (int) $p['id_pengajaran'] ? 'selected' : '' ?>
                    >
                        <?= e($p['nama_kelas']) ?> &mdash; <?= e($p['nama_mapel']) ?> (<?= e($p['nama_guru']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_siswa" class="form-label">Siswa</label>
            <select id="id_siswa" name="id_siswa" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                <?php foreach ($siswaList as $s): ?>
                    <option
                        value="<?= e($s['id_siswa']) ?>"
                        data-kelas="<?= e($s['id_kelas']) ?>"
                        <?= $idSiswa === (int) $s['id_siswa'] ? 'selected' : '' ?>
                    >
                        [<?= e($s['nama_kelas']) ?>] <?= e($s['nis']) ?> - <?= e($s['nama_siswa']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="jenis_penilaian" class="form-label">Jenis Penilaian</label>
            <select id="jenis_penilaian" name="jenis_penilaian" class="form-control" required>
                <?php foreach (['tugas', 'UTS', 'UAS'] as $j): ?>
                    <option value="<?= e($j) ?>" <?= $jenis === $j ? 'selected' : '' ?>><?= e($j) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="semester" class="form-label">Semester</label>
            <select id="semester" name="semester" class="form-control" required>
                <option value="1" <?= $semester === 1 ? 'selected' : '' ?>>Semester 1</option>
                <option value="2" <?= $semester === 2 ? 'selected' : '' ?>>Semester 2</option>
            </select>
        </div>

        <div class="form-group">
            <label for="skor" class="form-label">Skor (0 &ndash; 100)</label>
            <input type="number" id="skor" name="skor" class="form-control" min="0" max="100" step="0.01" value="<?= e($skor) ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Nilai</button>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pengajaranSel = document.getElementById('id_pengajaran');
    const siswaSel = document.getElementById('id_siswa');
    if (!pengajaranSel || !siswaSel) return;

    const filterSiswa = () => {
        const opt = pengajaranSel.options[pengajaranSel.selectedIndex];
        const kelasId = opt ? opt.getAttribute('data-kelas') : null;

        Array.from(siswaSel.options).forEach((sOpt) => {
            if (!sOpt.value) return;
            const match = !kelasId || sOpt.getAttribute('data-kelas') === kelasId;
            sOpt.hidden = !match;
            if (!match && sOpt.selected) {
                siswaSel.value = '';
            }
        });
    };

    pengajaranSel.addEventListener('change', filterSiswa);
    filterSiswa();
});
</script>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
