<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/guru/index.php');
}

$idGuru = (int) ($_POST['id_guru'] ?? 0);
$stmt = $pdo->prepare('SELECT id_user FROM guru WHERE id_guru = ? LIMIT 1');
$stmt->execute([$idGuru]);
$guru = $stmt->fetch();

if (!$guru) {
    setFlash('danger', 'Data guru tidak ditemukan.');
    redirect('modules/guru/index.php');
}

try {
    $del = $pdo->prepare('DELETE FROM users WHERE id_user = ?');
    $del->execute([$guru['id_user']]);
    setFlash('success', 'Data guru dan akunnya berhasil dihapus.');
} catch (PDOException $e) {
    setFlash('danger', friendlyDbError($e, 'Guru tidak dapat dihapus karena masih menjadi wali kelas atau memiliki pengajaran.'));
}

redirect('modules/guru/index.php');
