<?php
/**
 * includes/navbar.php
 */
?>
<div id="sidebar-overlay"></div>

<nav class="navbar-perpus">
    <!-- Toggle Sidebar -->
    <button class="btn-toggle-sidebar" id="btn-toggle-sidebar" title="Toggle Sidebar">
        <i class="bi bi-list"></i>
    </button>

    <!-- Brand -->
    <a href="<?= $base_url ?>/dashboard.php" class="navbar-brand">
        <i class="bi bi-book-half"></i>
        SI-<span>PERPUS</span>
    </a>

    <!-- Kanan -->
    <div class="ms-auto d-flex align-items-center gap-2">

        <!-- Dropdown User -->
        <div class="dropdown">
            <button class="dropdown-toggle d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                <div class="navbar-user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <span class="d-none d-sm-inline text-white" style="font-size:0.845rem;font-weight:500;">
                    <?= htmlspecialchars($_SESSION['nama_petugas'] ?? 'Petugas') ?>
                </span>
                <i class="bi bi-chevron-down text-white d-none d-sm-inline" style="font-size:0.65rem;opacity:0.6;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-1">
                <li>
                    <div class="px-3 py-2 border-bottom" style="border-color:#e8eef1 !important;">
                        <div style="font-size:0.875rem;font-weight:600;color:#213448;">
                            <?= htmlspecialchars($_SESSION['nama_petugas'] ?? '-') ?>
                        </div>
                        <small class="text-muted" style="font-size:0.76rem;">
                            <?= ucfirst(htmlspecialchars($_SESSION['level'] ?? 'petugas')) ?>
                        </small>
                    </div>
                </li>
                <li>
                    <a class="dropdown-item" href="<?= $base_url ?>/modules/pengaturan/index.php">
                        <i class="bi bi-gear me-2" style="color:#547792;"></i>Pengaturan
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item text-danger" href="<?= $base_url ?>/logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
(function tick() {
    const el = document.getElementById('clock');
    if (el) {
        el.textContent = new Date().toLocaleString('id-ID', {
            weekday:'short', day:'2-digit', month:'short',
            year:'numeric', hour:'2-digit', minute:'2-digit'
        });
    }
    setTimeout(tick, 30000);
})();
</script>
