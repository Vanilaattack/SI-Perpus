<?php
/**
 * modules/laporan/buku.php — Laporan Data Buku
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Laporan Buku';
require_once '../../includes/header.php';

$query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku ASC");
$total = mysqli_num_rows($query);

$total_stok    = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(stok) FROM buku"))[0] ?? 0;
$total_habis   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM buku WHERE stok = 0"))[0];
$total_rendah  = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM buku WHERE stok BETWEEN 1 AND 2"))[0];
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Laporan Data Buku</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Laporan Buku</li>
                </ol>
            </nav>
        </div>
        <button id="btn-print-laporan" class="btn btn-primary-perpus no-print">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
    </div>

    <!-- Print Header -->
    <div class="print-header text-center mb-4">
        <h3>PERPUSTAKAAN DOMPU</h3>
        <h4>LAPORAN DATA BUKU</h4>
        <p>Dicetak: <?= date('d/m/Y H:i') ?></p>
        <hr>
    </div>

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-green-1">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div>
                    <div class="stat-number"><?= $total ?></div>
                    <div class="stat-label">Total Judul</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-green-2">
                <div class="stat-icon"><i class="bi bi-stack"></i></div>
                <div>
                    <div class="stat-number"><?= $total_stok ?></div>
                    <div class="stat-label">Total Stok</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-orange">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <div class="stat-number"><?= $total_rendah ?></div>
                    <div class="stat-label">Stok Rendah</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background:linear-gradient(135deg,#dc3545,#a71d2a);">
                <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                <div>
                    <div class="stat-number"><?= $total_habis ?></div>
                    <div class="stat-label">Stok Habis</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <span><i class="bi bi-table me-1"></i>Daftar Buku</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><code><?= htmlspecialchars($row['kode_buku']) ?></code></td>
                                <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                <td><?= htmlspecialchars($row['pengarang']) ?></td>
                                <td><?= htmlspecialchars($row['penerbit'] ?: '-') ?></td>
                                <td><?= htmlspecialchars($row['tahun_terbit'] ?: '-') ?></td>
                                <td>
                                    <span class="badge <?= $row['stok'] == 0 ? 'bg-danger' : ($row['stok'] <= 2 ? 'bg-warning text-dark' : 'bg-success') ?>">
                                        <?= $row['stok'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
