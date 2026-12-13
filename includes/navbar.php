<?php
declare(strict_types=1);

$currentUser = $_SESSION['user'] ?? null;
?>
<header class="topbar">
    <div class="container topbar-inner">
        <a href="<?= e(url('index.php')) ?>" class="brand">
            <span class="brand-badge">SIAKAD</span>
            <span class="brand-text"><?= e(SCHOOL_NAME) ?></span>
        </a>

        <nav class="nav-links" aria-label="Navigasi Utama">
            <a href="<?= e(url('index.php')) ?>" class="nav-link <?= e(isActiveMenu('dashboard')) ?>">Dashboard</a>
            <a href="<?= e(url('modules/siswa/index.php')) ?>" class="nav-link <?= e(isActiveMenu('siswa')) ?>">Siswa</a>
            <a href="<?= e(url('modules/guru/index.php')) ?>" class="nav-link <?= e(isActiveMenu('guru')) ?>">Guru</a>
            <a href="<?= e(url('modules/kelas/index.php')) ?>" class="nav-link <?= e(isActiveMenu('kelas')) ?>">Kelas</a>
            <a href="<?= e(url('modules/mapel/index.php')) ?>" class="nav-link <?= e(isActiveMenu('mapel')) ?>">Mapel</a>
            <a href="<?= e(url('modules/pengajaran/index.php')) ?>" class="nav-link <?= e(isActiveMenu('pengajaran')) ?>">Pengajaran</a>
            <a href="<?= e(url('modules/nilai/index.php')) ?>" class="nav-link <?= e(isActiveMenu('nilai')) ?>">Nilai</a>
            <a href="<?= e(url('modules/laporan/index.php')) ?>" class="nav-link <?= e(isActiveMenu('laporan')) ?>">Laporan</a>
        </nav>

        <div class="topbar-user">
            <?php if ($currentUser !== null): ?>
                <span class="user-pill">
                    <?= e($currentUser['username']) ?>
                    <small>(<?= e($currentUser['role']) ?>)</small>
                </span>
                <a href="<?= e(url('auth/logout.php')) ?>" class="btn btn-sm btn-outline">Keluar</a>
            <?php else: ?>
                <span class="user-pill">Mode Publik</span>
            <?php endif; ?>
        </div>
    </div>
</header>
