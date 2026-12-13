<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/app.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/pengajaran/index.php');
}

$idPengajaran = (int) ($_POST['id_pengajaran'] ?? 0);

try {
    $del = $pdo->prepare('DELETE FROM pengajaran WHERE id_pengajaran = ?');
    $del->execute([$idPengajaran]);
    if ($del->rowCount() === 0) {
        setFlash('danger', 'Data pengajaran tidak ditemukan.');
    } else {
        setFlash('success', 'Data pengajaran berhasil dihapus.');
    }
} catch (PDOException $e) {
    setFlash('danger', friendlyDbError($e, 'Pengajaran tidak dapat dihapus karena sudah memiliki data nilai.'));
}

redirect('modules/pengajaran/index.php');
