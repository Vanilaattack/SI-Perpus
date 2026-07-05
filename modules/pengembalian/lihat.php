<?php
/**
 * modules/pengembalian/lihat.php — Detail Pengembalian
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Detail Pengembalian';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

$stmt = mysqli_prepare($koneksi,
    "SELECT p.*, a.nama_anggota, a.kode_anggota, a.alamat, a.no_telp,
            b.judul_buku, b.kode_buku, b.pengarang,
            pt.nama_petugas
     FROM peminjaman p
     JOIN anggota a  ON p.id_anggota = a.id_anggota
     JOIN buku b     ON p.id_buku    = b.id_buku
     LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
     WHERE p.id_peminjaman = ? AND p.status = 'dikembalikan'"
);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) { header('Location: index.php'); exit; }

$denda = hitungDenda($data['tgl_kembali_aktual'], $data['tgl_harus_kembali']);

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Bukti Pengembalian</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Pengembalian</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            <button onclick="window.print()" class="btn btn-primary-perpus">
                <i class="bi bi-printer me-1"></i>Cetak Bukti
            </button>
        </div>
    </div>

    <!-- Print Header -->
    <div class="print-header text-center mb-4">
        <h3>PERPUSTAKAAN DOMPU</h3>
        <h5>Bukti Pengembalian Buku</h5>
        <p>Tanggal cetak: <?= date('d/m/Y H:i') ?></p>
        <hr>
    </div>

    <div class="card" style="max-width: 700px;">
        <div class="card-header"><i class="bi bi-receipt me-1"></i>Rincian Pengembalian</div>
        <div class="card-body p-4">
            <table class="table table-bordered table-sm">
                <tr class="table-success">
                    <th colspan="2" class="text-center">INFORMASI ANGGOTA</th>
                </tr>
                <tr>
                    <td style="width:40%">Kode Anggota</td>
                    <td><strong><?= htmlspecialchars($data['kode_anggota']) ?></strong></td>
                </tr>
                <tr>
                    <td>Nama Anggota</td>
                    <td><?= htmlspecialchars($data['nama_anggota']) ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><?= htmlspecialchars($data['alamat']) ?></td>
                </tr>
                <tr class="table-success">
                    <th colspan="2" class="text-center">INFORMASI BUKU</th>
                </tr>
                <tr>
                    <td>Kode Buku</td>
                    <td><strong><?= htmlspecialchars($data['kode_buku']) ?></strong></td>
                </tr>
                <tr>
                    <td>Judul Buku</td>
                    <td><?= htmlspecialchars($data['judul_buku']) ?></td>
                </tr>
                <tr>
                    <td>Pengarang</td>
                    <td><?= htmlspecialchars($data['pengarang']) ?></td>
                </tr>
                <tr class="table-success">
                    <th colspan="2" class="text-center">DETAIL TRANSAKSI</th>
                </tr>
                <tr>
                    <td>Tanggal Pinjam</td>
                    <td><?= date('d/m/Y', strtotime($data['tgl_pinjam'])) ?></td>
                </tr>
                <tr>
                    <td>Harus Kembali</td>
                    <td><?= date('d/m/Y', strtotime($data['tgl_harus_kembali'])) ?></td>
                </tr>
                <tr>
                    <td>Dikembalikan</td>
                    <td><?= date('d/m/Y', strtotime($data['tgl_kembali_aktual'])) ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>
                        <?php if ($denda > 0): ?>
                            <span class="badge badge-terlambat">Terlambat</span>
                        <?php else: ?>
                            <span class="badge badge-dikembalikan">Tepat Waktu</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr class="<?= $denda > 0 ? 'table-danger' : 'table-success' ?>">
                    <td><strong>Denda</strong></td>
                    <td><strong class="<?= $denda > 0 ? 'text-danger' : 'text-success' ?>"><?= formatRupiah($denda) ?></strong></td>
                </tr>
                <tr>
                    <td>Petugas</td>
                    <td><?= htmlspecialchars($data['nama_petugas'] ?? '-') ?></td>
                </tr>
            </table>

            <div class="text-end mt-4 print-only" style="display:none;" id="ttd-section">
                <p>Dompu, <?= date('d/m/Y') ?></p>
                <br><br><br>
                <p>___________________________</p>
                <p>Petugas Perpustakaan</p>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    #ttd-section { display: block !important; }
}
</style>

<?php require_once '../../includes/footer.php'; ?>
