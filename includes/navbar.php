<?php
declare(strict_types=1);

$currentUser = $_SESSION['user'] ?? null;
$role = $currentUser['role'] ?? null;

$isMasterActive = isActiveMenu('siswa') !== ''
    || isActiveMenu('guru') !== ''
    || isActiveMenu('kelas') !== ''
    || isActiveMenu('mapel') !== ''
    || isActiveMenu('pengajaran') !== '';
?>
<header class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <a href="<?= e(url('index.php')) ?>" class="brand">
                <span class="brand-badge">SIAKAD</span>
                <span class="brand-text"><?= e(SCHOOL_NAME) ?></span>
            </a>

            <?php if ($currentUser !== null): ?>
                <button
                    type="button"
                    class="nav-toggle"
                    id="nav-toggle"
                    aria-controls="nav-menu"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            <?php endif; ?>
        </div>

        <?php if ($currentUser !== null): ?>
            <div class="nav-collapse" id="nav-menu">
                <nav class="nav-links" aria-label="Navigasi Utama">
                    <a href="<?= e(url('index.php')) ?>" class="nav-link <?= e(isActiveMenu('dashboard')) ?>">Dashboard</a>

                    <?php if ($role === 'admin'): ?>
                        <div class="nav-dropdown">
                            <button
                                type="button"
                                class="nav-link nav-dropdown-toggle <?= $isMasterActive ? 'active' : '' ?>"
                                aria-expanded="false"
                                aria-haspopup="true"
                            >
                                <span>Data Master</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </button>
                            <div class="nav-dropdown-menu" hidden>
                                <a href="<?= e(url('modules/siswa/index.php')) ?>" class="nav-dropdown-item <?= e(isActiveMenu('siswa')) ?>">Siswa</a>
                                <a href="<?= e(url('modules/guru/index.php')) ?>" class="nav-dropdown-item <?= e(isActiveMenu('guru')) ?>">Guru</a>
                                <a href="<?= e(url('modules/kelas/index.php')) ?>" class="nav-dropdown-item <?= e(isActiveMenu('kelas')) ?>">Kelas</a>
                                <a href="<?= e(url('modules/mapel/index.php')) ?>" class="nav-dropdown-item <?= e(isActiveMenu('mapel')) ?>">Mapel</a>
                                <a href="<?= e(url('modules/pengajaran/index.php')) ?>" class="nav-dropdown-item <?= e(isActiveMenu('pengajaran')) ?>">Pengajaran</a>
                            </div>
                        </div>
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

                <div class="topbar-user">
                    <span class="user-pill">
                        <?= e($currentUser['display_name'] ?? $currentUser['username']) ?>
                        <small>(<?= e($role) ?>)</small>
                    </span>
                    <a href="<?= e(url('auth/logout.php')) ?>" class="btn btn-sm btn-outline">Keluar</a>
                </div>
            </div>
        <?php else: ?>
            <div class="topbar-user">
                <a href="<?= e(url('auth/login.php')) ?>" class="btn btn-sm">Masuk</a>
            </div>
        <?php endif; ?>
    </div>
</header>
