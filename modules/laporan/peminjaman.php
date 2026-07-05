<?php
/**
 * modules/laporan/peminjaman.php — Laporan Peminjaman & Pengembalian
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Laporan Peminjaman';
require_once '../../includes/header.php';

// Filter tanggal
$tgl_awal  = escape($_GET['tgl_awal']  ?? '');
$tgl_akhir = escape($_GET['tgl_akhir'] ?? '');

if ($tgl_awal === '') {
    $tgl_awal = date('Y-01-01');
}
if ($tgl_akhir === '') {
    $tgl_akhir = date('Y-m-d');
}

$query = mysqli_query($koneksi,
    "SELECT p.*, a.nama_anggota, a.kode_anggota, b.judul_buku, b.kode_buku,
            DATEDIFF(
                COALESCE(p.tgl_kembali_aktual, CURDATE()),
                p.tgl_harus_kembali
            ) AS hari_telat
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b    ON p.id_buku    = b.id_buku
     WHERE p.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'
     ORDER BY p.tgl_pinjam ASC"
);
$total = mysqli_num_rows($query);

$stat = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT
        COUNT(*) AS total,
        SUM(status='dipinjam') AS dipinjam,
        SUM(status='dikembalikan') AS dikembalikan,
        SUM(status='dipinjam' AND tgl_harus_kembali < CURDATE()) AS terlambat
     FROM peminjaman
     WHERE tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'"
));
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Laporan Peminjaman</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Laporan Peminjaman</li>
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
        <h4>LAPORAN TRANSAKSI PEMINJAMAN</h4>
        <p>Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> s/d <?= date('d/m/Y', strtotime($tgl_akhir)) ?></p>
        <p>Dicetak: <?= date('d/m/Y H:i') ?></p>
        <hr>
    </div>

    <!-- Filter Tanggal -->
    <div class="card mb-3 no-print">
        <div class="card-body py-2 px-3">
            <form method="GET" class="d-flex align-items-center gap-3 flex-wrap">
                <label class="fw-600 mb-0">Filter Periode:</label>
                <div class="d-flex align-items-center gap-2">
                    <label class="mb-0 text-muted small">Dari</label>
                    <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= $tgl_awal ?>">
                    <label class="mb-0 text-muted small">s/d</label>
                    <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= $tgl_akhir ?>">
                </div>
                <button type="submit" class="btn btn-sm btn-secondary-perpus">Tampilkan</button>
            </form>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card bg-green-1">
                <div class="stat-icon"><i class="bi bi-list-ul"></i></div>
                <div><div class="stat-number"><?= $stat['total'] ?></div><div class="stat-label">Total</div></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-green-2">
                <div class="stat-icon"><i class="bi bi-arrow-up-circle"></i></div>
                <div><div class="stat-number"><?= $stat['dipinjam'] ?></div><div class="stat-label">Dipinjam</div></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-green-3">
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                <div><div class="stat-number"><?= $stat['dikembalikan'] ?></div><div class="stat-label">Dikembalikan</div></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-orange">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div><div class="stat-number"><?= $stat['terlambat'] ?></div><div class="stat-label">Terlambat</div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Harus Kembali</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Tidak ada data pada periode ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php
                            $no = 1;
                            $total_denda = 0;
                            while ($row = mysqli_fetch_assoc($query)):
                                $terlambat = $row['hari_telat'] > 0;
                                $denda = 0;
                                if ($row['status'] === 'dikembalikan' && $row['tgl_kembali_aktual']) {
                                    $denda = hitungDenda($row['tgl_kembali_aktual'], $row['tgl_harus_kembali']);
                                }
                                $total_denda += $denda;
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_anggota']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($row['kode_anggota']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_pinjam'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_harus_kembali'])) ?></td>
                                    <td><?= $row['tgl_kembali_aktual'] ? date('d/m/Y', strtotime($row['tgl_kembali_aktual'])) : '-' ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'dikembalikan'): ?>
                                            <?php if ($terlambat): ?>
                                                <span class="badge badge-terlambat">Terlambat</span>
                                            <?php else: ?>
                                                <span class="badge badge-dikembalikan">Kembali</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php if (strtotime($row['tgl_harus_kembali']) < time()): ?>
                                                <span class="badge badge-terlambat">Terlambat</span>
                                            <?php else: ?>
                                                <span class="badge badge-dipinjam">Dipinjam</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="<?= $denda > 0 ? 'text-danger fw-600' : '' ?>">
                                        <?= $denda > 0 ? formatRupiah($denda) : '-' ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <tr class="fw-600 bg-green-light">
                                <td colspan="7" class="text-end">Total Denda Terkumpul:</td>
                                <td class="text-danger"><?= formatRupiah($total_denda) ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
