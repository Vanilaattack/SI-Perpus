<?php
/**
 * modules/peminjaman/lihat.php — Detail Peminjaman
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Detail Peminjaman';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

$stmt = mysqli_prepare($koneksi,
    "SELECT p.*, a.nama_anggota, a.kode_anggota, a.alamat, a.no_telp, a.kategori,
            b.judul_buku, b.kode_buku, b.pengarang,
            pt.nama_petugas
     FROM peminjaman p
     JOIN anggota a  ON p.id_anggota = a.id_anggota
     JOIN buku b     ON p.id_buku    = b.id_buku
     LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
     WHERE p.id_peminjaman = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$data) { header('Location: index.php'); exit; }

$denda = 0;
if ($data['status'] === 'dikembalikan' && $data['tgl_kembali_aktual']) {
    $denda = hitungDenda($data['tgl_kembali_aktual'], $data['tgl_harus_kembali']);
} elseif ($data['status'] === 'dipinjam') {
    $today = date('Y-m-d');
    $denda = hitungDenda($today, $data['tgl_harus_kembali']);
}

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Detail Peminjaman</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Peminjaman</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            <button onclick="window.print()" class="btn btn-primary-perpus">
                <i class="bi bi-printer me-1"></i>Cetak
            </button>
        </div>
    </div>

    <!-- Print Header -->
    <div class="print-header text-center mb-4">
        <h3>PERPUSTAKAAN DOMPU</h3>
        <h5>Bukti Peminjaman Buku</h5>
        <hr>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-person me-1"></i>Data Anggota</div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr><td class="text-muted" style="width:40%">Kode</td><td><strong><?= htmlspecialchars($data['kode_anggota']) ?></strong></td></tr>
                        <tr><td class="text-muted">Nama</td><td><?= htmlspecialchars($data['nama_anggota']) ?></td></tr>
                        <tr><td class="text-muted">Kategori</td><td><?= htmlspecialchars($data['kategori']) ?></td></tr>
                        <tr><td class="text-muted">Alamat</td><td><?= htmlspecialchars($data['alamat']) ?></td></tr>
                        <tr><td class="text-muted">Telepon</td><td><?= htmlspecialchars($data['no_telp'] ?: '-') ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-book me-1"></i>Data Buku</div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr><td class="text-muted" style="width:40%">Kode</td><td><strong><?= htmlspecialchars($data['kode_buku']) ?></strong></td></tr>
                        <tr><td class="text-muted">Judul</td><td><?= htmlspecialchars($data['judul_buku']) ?></td></tr>
                        <tr><td class="text-muted">Pengarang</td><td><?= htmlspecialchars($data['pengarang']) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-info-circle me-1"></i>Detail Transaksi</div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <small class="text-muted d-block">Tgl Pinjam</small>
                            <strong><?= date('d MMMM Y', strtotime($data['tgl_pinjam'])) ?></strong>
                            <strong><?= date('d/m/Y', strtotime($data['tgl_pinjam'])) ?></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Harus Kembali</small>
                            <strong><?= date('d/m/Y', strtotime($data['tgl_harus_kembali'])) ?></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Tgl Kembali Aktual</small>
                            <strong><?= $data['tgl_kembali_aktual'] ? date('d/m/Y', strtotime($data['tgl_kembali_aktual'])) : '-' ?></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Status</small>
                            <?php if ($data['status'] === 'dikembalikan'): ?>
                                <span class="badge badge-dikembalikan">Dikembalikan</span>
                            <?php elseif (strtotime($data['tgl_harus_kembali']) < time()): ?>
                                <span class="badge badge-terlambat">Terlambat</span>
                            <?php else: ?>
                                <span class="badge badge-dipinjam">Dipinjam</span>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-3 mt-2">
                            <small class="text-muted d-block">Denda</small>
                            <strong class="<?= $denda > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= formatRupiah($denda) ?>
                            </strong>
                        </div>
                        <div class="col-md-3 mt-2">
                            <small class="text-muted d-block">Petugas</small>
                            <strong><?= htmlspecialchars($data['nama_petugas'] ?? '-') ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($data['status'] === 'dipinjam'): ?>
        <div class="mt-3 no-print">
            <a href="<?= $base_url ?>/modules/pengembalian/tambah.php?id_pinjam=<?= $data['id_peminjaman'] ?>"
               class="btn btn-primary-perpus">
                <i class="bi bi-arrow-return-left me-1"></i>Proses Pengembalian
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../../includes/footer.php'; ?>
