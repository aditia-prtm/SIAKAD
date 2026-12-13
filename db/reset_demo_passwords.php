<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Script ini hanya boleh dijalankan lewat CLI.\n");
}

require_once dirname(__DIR__) . '/config/database.php';

$demoPassword = 'password123';
$newHash = password_hash($demoPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('UPDATE users SET password_hash = ?');
$stmt->execute([$newHash]);

echo "Berhasil memperbarui password {$stmt->rowCount()} akun demo menjadi '{$demoPassword}'.\n";
