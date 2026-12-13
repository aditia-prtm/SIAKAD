<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/mapel/index.php');
}

$idMapel = (int) ($_POST['id_mapel'] ?? 0);

try {
    $del = $pdo->prepare('DELETE FROM mapel WHERE id_mapel = ?');
    $del->execute([$idMapel]);
    if ($del->rowCount() === 0) {
        setFlash('danger', 'Data mata pelajaran tidak ditemukan.');
    } else {
        setFlash('success', 'Mata pelajaran berhasil dihapus.');
    }
} catch (PDOException $e) {
    setFlash('danger', friendlyDbError($e, 'Mata pelajaran tidak dapat dihapus karena masih digunakan di data pengajaran.'));
}

redirect('modules/mapel/index.php');
