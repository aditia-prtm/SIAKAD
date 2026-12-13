<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

$user = requireRole(['admin', 'guru']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/nilai/index.php');
}

$idNilai = (int) ($_POST['id_nilai'] ?? 0);

$stmt = $pdo->prepare('
    SELECT n.id_nilai, p.id_guru
    FROM nilai n
    JOIN pengajaran p ON p.id_pengajaran = n.id_pengajaran
    WHERE n.id_nilai = ?
    LIMIT 1
');
$stmt->execute([$idNilai]);
$nilai = $stmt->fetch();

if (!$nilai) {
    setFlash('danger', 'Data nilai tidak ditemukan.');
    redirect('modules/nilai/index.php');
}

if ($user['role'] === 'guru' && (int) $nilai['id_guru'] !== (int) $user['profile_id']) {
    setFlash('danger', 'Anda tidak berhak menghapus nilai milik guru lain.');
    redirect('modules/nilai/index.php');
}

try {
    $del = $pdo->prepare('DELETE FROM nilai WHERE id_nilai = ?');
    $del->execute([$idNilai]);
    setFlash('success', 'Data nilai berhasil dihapus.');
} catch (PDOException $e) {
    setFlash('danger', friendlyDbError($e, 'Gagal menghapus data nilai.'));
}

redirect('modules/nilai/index.php');
