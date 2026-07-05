<?php
/**
 * 403.php — Halaman Forbidden
 */
session_start();
require_once 'config/koneksi.php';
require_once 'cek_login.php';

$page_title = '403 Forbidden';
require_once 'includes/header.php';
?>

<?php require_once 'includes/navbar.php'; ?>
<?php require_once 'includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">403 Forbidden</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">403 Forbidden</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="error-page">
        <div class="error-card">
            <div class="error-badge">403</div>
            <h1 class="error-title">Akses Ditolak</h1>
            <p class="error-text">
                Anda tidak memiliki izin untuk membuka halaman ini.
                Silakan kembali ke dashboard atau hubungi Administrator jika Anda yakin ini sebuah kesalahan.
            </p>
            <div class="error-actions">
                <a href="<?= $base_url ?>/dashboard.php" class="btn btn-primary-perpus">Kembali ke Dashboard</a>
                <a href="<?= $base_url ?>" class="btn btn-secondary-perpus">Beranda</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
