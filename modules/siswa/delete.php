<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/siswa/index.php');
}

$idSiswa = (int) ($_POST['id_siswa'] ?? 0);
$stmt = $pdo->prepare('SELECT id_user FROM siswa WHERE id_siswa = ? LIMIT 1');
$stmt->execute([$idSiswa]);
$siswa = $stmt->fetch();

if (!$siswa) {
    setFlash('danger', 'Data siswa tidak ditemukan.');
    redirect('modules/siswa/index.php');
}

try {
    $del = $pdo->prepare('DELETE FROM users WHERE id_user = ?');
    $del->execute([$siswa['id_user']]);
    setFlash('success', 'Data siswa, akun login, dan nilainya berhasil dihapus.');
} catch (PDOException $e) {
    setFlash('danger', friendlyDbError($e, 'Gagal menghapus data siswa.'));
}

redirect('modules/siswa/index.php');
