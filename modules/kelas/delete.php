<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/kelas/index.php');
}

$idKelas = (int) ($_POST['id_kelas'] ?? 0);

try {
    $del = $pdo->prepare('DELETE FROM kelas WHERE id_kelas = ?');
    $del->execute([$idKelas]);
    if ($del->rowCount() === 0) {
        setFlash('danger', 'Data kelas tidak ditemukan.');
    } else {
        setFlash('success', 'Data kelas berhasil dihapus.');
    }
} catch (PDOException $e) {
    setFlash('danger', friendlyDbError($e, 'Kelas tidak dapat dihapus karena masih memiliki siswa atau pengajaran.'));
}

redirect('modules/kelas/index.php');
