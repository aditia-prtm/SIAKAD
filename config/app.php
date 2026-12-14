<?php
declare(strict_types=1);

define('APP_NAME', 'SIAKAD Sekolah');
define('SCHOOL_NAME', 'SMAN 0 Palembang');
define('DEFAULT_SEMESTER', 1);

// Bobot nilai akhir (sesuai Q13 di db/DML_Progres3.sql)
define('BOBOT_TUGAS', 0.30);
define('BOBOT_UTS', 0.30);
define('BOBOT_UAS', 0.40);

// Hitung BASE_URL otomatis agar berjalan di `php -S` maupun subfolder XAMPP
if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $appRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: '');
    $baseUrl = '';

    if ($docRoot !== '' && str_starts_with($appRoot, $docRoot)) {
        $baseUrl = substr($appRoot, strlen($docRoot));
    }

    define('BASE_URL', rtrim($baseUrl, '/'));
}
