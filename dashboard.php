<?php
/**
 * dashboard.php — Halaman Utama SI-PERPUS
 */
session_start();
require_once 'config/koneksi.php';
require_once 'cek_login.php';

$page_title = 'Dashboard';
$pesan = $_GET['pesan'] ?? '';
require_once 'includes/header.php';

// ---- Statistik ----
$total_buku     = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM buku"))[0];
$total_anggota  = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM anggota"))[0];
$total_pinjam   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'"))[0];
$total_terlambat= mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam' AND tgl_harus_kembali < CURDATE()"))[0];

// ---- Peminjaman Aktif Terbaru ----
$q_pinjam_aktif = mysqli_query($koneksi,
    "SELECT p.id_peminjaman, a.nama_anggota, a.kode_anggota, b.judul_buku,
            p.tgl_pinjam, p.tgl_harus_kembali,
            DATEDIFF(CURDATE(), p.tgl_harus_kembali) AS hari_telat
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b    ON p.id_buku = b.id_buku
     WHERE p.status = 'dipinjam'
     ORDER BY p.tgl_pinjam DESC
     LIMIT 8"
);

// ---- Buku Stok Rendah ----
$q_stok_rendah = mysqli_query($koneksi,
    "SELECT judul_buku, pengarang, stok FROM buku WHERE stok <= 2 ORDER BY stok ASC LIMIT 5"
);
?>

<?php require_once 'includes/navbar.php'; ?>
<?php require_once 'includes/sidebar.php'; ?>

<div id="main-content">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h4 class="page-title">Dashboard</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Beranda</li>
                </ol>
            </nav>
        </div>
    </div>

    <?php if ($pesan === 'akses_ditolak'): ?>
        <div class="alert alert-access-denied access-denied-panel alert-dismissible mb-4" role="alert">
            <div class="access-denied-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <div class="access-denied-content">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="access-denied-badge">Admin Only</span>
                    <h6 class="access-denied-title mb-0">Akses dibatasi</h6>
                </div>
                <p class="access-denied-text mb-0">
                    Halaman <strong>Pengaturan</strong> hanya dapat dibuka oleh Administrator.
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-green-1">
                <div class="stat-icon"><i class="bi bi-book"></i></div>
                <div>
                    <div class="stat-number"><?= number_format($total_buku) ?></div>
                    <div class="stat-label">Total Judul Buku</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-green-2">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div>
                    <div class="stat-number"><?= number_format($total_anggota) ?></div>
                    <div class="stat-label">Total Anggota</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-green-3">
                <div class="stat-icon"><i class="bi bi-arrow-up-right-circle"></i></div>
                <div>
                    <div class="stat-number"><?= number_format($total_pinjam) ?></div>
                    <div class="stat-label">Sedang Dipinjam</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-orange">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <div class="stat-number"><?= number_format($total_terlambat) ?></div>
                    <div class="stat-label">Terlambat Kembali</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Tabel Peminjaman Aktif -->
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-header">
                    Peminjaman Aktif Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table-perpus">
                            <thead>
                                <tr>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($q_pinjam_aktif) === 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                            Tidak ada peminjaman aktif
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php while ($row = mysqli_fetch_assoc($q_pinjam_aktif)): ?>
                                        <?php $terlambat = $row['hari_telat'] > 0; ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($row['nama_anggota']) ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($row['kode_anggota']) ?></small>
                                            </td>
                                            <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['tgl_pinjam'])) ?></td>
                                            <td>
                                                <?= date('d/m/Y', strtotime($row['tgl_harus_kembali'])) ?>
                                                <?php if ($terlambat): ?>
                                                    <br><small class="text-danger fw-600">
                                                        +<?= $row['hari_telat'] ?> hari
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($terlambat): ?>
                                                    <span class="badge badge-terlambat rounded-pill">Terlambat</span>
                                                <?php else: ?>
                                                    <span class="badge badge-dipinjam rounded-pill">Dipinjam</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top py-2 px-3 no-print">
                    <a href="<?= $base_url ?>/modules/peminjaman/index.php"
                       class="btn btn-sm btn-secondary-perpus">
                        Lihat Semua Peminjaman <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div><!-- /#main-content -->

<?php require_once 'includes/footer.php'; ?>
