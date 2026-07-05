<?php
/**
 * modules/laporan/denda.php — Laporan Denda
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Laporan Denda';
require_once '../../includes/header.php';

$tgl_awal  = escape($_GET['tgl_awal']  ?? date('Y-m-01'));
$tgl_akhir = escape($_GET['tgl_akhir'] ?? date('Y-m-d'));

// Hanya yang terlambat (denda > 0)
$query = mysqli_query($koneksi,
    "SELECT p.*, a.nama_anggota, a.kode_anggota, b.judul_buku,
            DATEDIFF(p.tgl_kembali_aktual, p.tgl_harus_kembali) AS hari_telat
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b    ON p.id_buku    = b.id_buku
     WHERE p.status = 'dikembalikan'
       AND p.tgl_kembali_aktual > p.tgl_harus_kembali
       AND p.tgl_kembali_aktual BETWEEN '$tgl_awal' AND '$tgl_akhir'
     ORDER BY p.tgl_kembali_aktual ASC"
);
$total = mysqli_num_rows($query);

$total_denda_row = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT SUM(denda) FROM peminjaman
     WHERE status='dikembalikan' AND denda > 0
     AND tgl_kembali_aktual BETWEEN '$tgl_awal' AND '$tgl_akhir'"
));
$total_denda = $total_denda_row[0] ?? 0;
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Laporan Denda</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Laporan Denda</li>
                </ol>
            </nav>
        </div>
        <button id="btn-print-laporan" class="btn btn-primary-perpus no-print">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
    </div>

    <!-- Print Header -->
    <div class="print-header text-center mb-4">
        <h3>PERPUSTAKAAN</h3>
        <h4>LAPORAN DENDA KETERLAMBATAN</h4>
        <p>Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> s/d <?= date('d/m/Y', strtotime($tgl_akhir)) ?></p>
        <p>Dicetak: <?= date('d/m/Y H:i') ?></p>
        <hr>
    </div>

    <!-- Filter -->
    <div class="card mb-3 no-print">
        <div class="card-body py-2 px-3">
            <form method="GET" class="d-flex align-items-center gap-3 flex-wrap">
                <label class="fw-600 mb-0">Periode:</label>
                <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= $tgl_awal ?>">
                <span class="text-muted">s/d</span>
                <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= $tgl_akhir ?>">
                <button type="submit" class="btn btn-sm btn-secondary-perpus">Tampilkan</button>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card bg-orange">
                <div class="stat-icon"><i class="bi bi-list-ul"></i></div>
                <div><div class="stat-number"><?= $total ?></div><div class="stat-label">Kasus Keterlambatan</div></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card" style="background:linear-gradient(135deg,#dc3545,#a71d2a);">
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-number" style="font-size:1.3rem;"><?= formatRupiah($total_denda) ?></div>
                    <div class="stat-label">Total Denda Terkumpul</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <span><i class="bi bi-table me-1"></i>Rincian Denda</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Harus Kembali</th>
                            <th>Tgl Kembali</th>
                            <th>Hari Telat</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Tidak ada denda pada periode ini. 
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <?php $denda = hitungDenda($row['tgl_kembali_aktual'], $row['tgl_harus_kembali']); ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_anggota']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($row['kode_anggota']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_harus_kembali'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_kembali_aktual'])) ?></td>
                                    <td class="text-danger fw-600"><?= $row['hari_telat'] ?> hari</td>
                                    <td class="text-danger fw-600"><?= formatRupiah($denda) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            <tr class="fw-600 bg-green-light">
                                <td colspan="6" class="text-end">Total:</td>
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
