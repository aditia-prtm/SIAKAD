<?php
declare(strict_types=1);

$currentUser = $_SESSION['user'] ?? null;
$role = $currentUser['role'] ?? null;
?>
<header class="topbar">
    <div class="container topbar-inner">
        <a href="<?= e(url('index.php')) ?>" class="brand">
            <span class="brand-badge">SIAKAD</span>
            <span class="brand-text"><?= e(SCHOOL_NAME) ?></span>
        </a>

        <?php if ($currentUser !== null): ?>
            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="<?= e(url('index.php')) ?>" class="nav-link <?= e(isActiveMenu('dashboard')) ?>">Dashboard</a>

                <?php if ($role === 'admin'): ?>
                    <a href="<?= e(url('modules/siswa/index.php')) ?>" class="nav-link <?= e(isActiveMenu('siswa')) ?>">Siswa</a>
                    <a href="<?= e(url('modules/guru/index.php')) ?>" class="nav-link <?= e(isActiveMenu('guru')) ?>">Guru</a>
                    <a href="<?= e(url('modules/kelas/index.php')) ?>" class="nav-link <?= e(isActiveMenu('kelas')) ?>">Kelas</a>
                    <a href="<?= e(url('modules/mapel/index.php')) ?>" class="nav-link <?= e(isActiveMenu('mapel')) ?>">Mapel</a>
                    <a href="<?= e(url('modules/pengajaran/index.php')) ?>" class="nav-link <?= e(isActiveMenu('pengajaran')) ?>">Pengajaran</a>
                    <a href="<?= e(url('modules/nilai/index.php')) ?>" class="nav-link <?= e(isActiveMenu('nilai')) ?>">Nilai</a>
                    <a href="<?= e(url('modules/laporan/index.php')) ?>" class="nav-link <?= e(isActiveMenu('laporan')) ?>">Laporan</a>
                <?php elseif ($role === 'guru'): ?>
                    <a href="<?= e(url('modules/kelas/index.php')) ?>" class="nav-link <?= e(isActiveMenu('kelas')) ?>">Kelas</a>
                    <a href="<?= e(url('modules/pengajaran/index.php')) ?>" class="nav-link <?= e(isActiveMenu('pengajaran')) ?>">Pengajaran</a>
                    <a href="<?= e(url('modules/nilai/index.php')) ?>" class="nav-link <?= e(isActiveMenu('nilai')) ?>">Nilai</a>
                    <a href="<?= e(url('modules/laporan/index.php')) ?>" class="nav-link <?= e(isActiveMenu('laporan')) ?>">Laporan</a>
                <?php elseif ($role === 'siswa'): ?>
                    <a href="<?= e(url('modules/nilai/index.php')) ?>" class="nav-link <?= e(isActiveMenu('nilai')) ?>">Nilai Saya</a>
                    <a href="<?= e(url('modules/laporan/nilai_akhir.php')) ?>" class="nav-link <?= e(isActiveMenu('laporan')) ?>">Nilai Akhir</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <div class="topbar-user">
            <?php if ($currentUser !== null): ?>
                <span class="user-pill">
                    <?= e($currentUser['display_name'] ?? $currentUser['username']) ?>
                    <small>(<?= e($role) ?>)</small>
                </span>
                <a href="<?= e(url('auth/logout.php')) ?>" class="btn btn-sm btn-outline">Keluar</a>
            <?php else: ?>
                <a href="<?= e(url('auth/login.php')) ?>" class="btn btn-sm">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</header>
