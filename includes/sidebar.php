<?php
/**
 * includes/sidebar.php
 */
$currentFile = basename($_SERVER['PHP_SELF']);
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));

function isActive($dir, $file = '') {
    global $currentDir, $currentFile;
    if ($file) return ($currentDir === $dir && $currentFile === $file) ? 'active' : '';
    return ($currentDir === $dir) ? 'active' : '';
}
?>
<nav id="sidebar">

    <!-- Dashboard -->
    <a href="<?= $base_url ?>/dashboard.php"
       class="nav-link <?= ($currentFile === 'dashboard.php') ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>

    <!-- Manajemen Data -->
    <div class="nav-divider"></div>
    <div class="sidebar-section"><h6>Data</h6></div>

    <a href="<?= $base_url ?>/modules/anggota/index.php"
       class="nav-link <?= isActive('anggota') ?>">
        <i class="bi bi-people"></i>
        <span>Anggota</span>
    </a>

    <a href="<?= $base_url ?>/modules/buku/index.php"
       class="nav-link <?= isActive('buku') ?>">
        <i class="bi bi-book-half"></i>
        <span>Buku</span>
    </a>

    <!-- Transaksi -->
    <div class="nav-divider"></div>
    <div class="sidebar-section"><h6>Transaksi</h6></div>

    <a href="<?= $base_url ?>/modules/peminjaman/index.php"
       class="nav-link <?= isActive('peminjaman') ?>">
        <i class="bi bi-arrow-up-right-circle"></i>
        <span>Peminjaman</span>
    </a>

    <a href="<?= $base_url ?>/modules/pengembalian/index.php"
       class="nav-link <?= isActive('pengembalian') ?>">
        <i class="bi bi-arrow-down-left-circle"></i>
        <span>Pengembalian</span>
    </a>

    <!-- Laporan -->
    <div class="nav-divider"></div>
    <div class="sidebar-section"><h6>Laporan</h6></div>

    <a href="#menu-laporan" class="nav-link <?= isActive('laporan') ?>"
       data-bs-toggle="collapse"
       aria-expanded="<?= ($currentDir === 'laporan') ? 'true' : 'false' ?>">
        <i class="bi bi-bar-chart-line"></i>
        <span>Laporan</span>
        <i class="bi bi-chevron-right arrow-icon"></i>
    </a>
    <div class="collapse <?= ($currentDir === 'laporan') ? 'show' : '' ?>" id="menu-laporan">
        <a href="<?= $base_url ?>/modules/laporan/anggota.php"
           class="nav-link <?= isActive('laporan','anggota.php') ?>">
            <i class="bi bi-person-lines-fill"></i><span>Anggota</span>
        </a>
        <a href="<?= $base_url ?>/modules/laporan/buku.php"
           class="nav-link <?= isActive('laporan','buku.php') ?>">
            <i class="bi bi-journals"></i><span>Buku</span>
        </a>
        <a href="<?= $base_url ?>/modules/laporan/peminjaman.php"
           class="nav-link <?= isActive('laporan','peminjaman.php') ?>">
            <i class="bi bi-list-check"></i><span>Peminjaman</span>
        </a>
        <a href="<?= $base_url ?>/modules/laporan/denda.php"
           class="nav-link <?= isActive('laporan','denda.php') ?>">
            <i class="bi bi-cash-coin"></i><span>Denda</span>
        </a>
    </div>

    <!-- Sistem -->
    <div class="nav-divider"></div>
    <div class="sidebar-section"><h6>Sistem</h6></div>

    <a href="<?= $base_url ?>/modules/pengaturan/index.php"
       class="nav-link <?= isActive('pengaturan') ?>">
        <i class="bi bi-gear"></i>
        <span>Pengaturan</span>
    </a>

    <a href="<?= $base_url ?>/logout.php" class="nav-link"
       style="color:rgba(255,160,160,0.75);"
       onclick="return confirm('Yakin ingin keluar?')">
        <i class="bi bi-box-arrow-left"></i>
        <span>Keluar</span>
    </a>

</nav>
