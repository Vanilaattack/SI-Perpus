<?php
/**
 * modules/pengembalian/tambah.php — Proses Pengembalian Buku
 * Otomatis menambah stok & update status peminjaman.
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Proses Pengembalian';
$error = '';

$id_pinjam = (int)($_GET['id_pinjam'] ?? $_POST['id_pinjam'] ?? 0);
if ($id_pinjam === 0) { header('Location: index.php'); exit; }

// Ambil data peminjaman
$stmt_get = mysqli_prepare($koneksi,
    "SELECT p.*, a.nama_anggota, a.kode_anggota, b.judul_buku, b.kode_buku, b.id_buku
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b    ON p.id_buku    = b.id_buku
     WHERE p.id_peminjaman = ? AND p.status = 'dipinjam'"
);
mysqli_stmt_bind_param($stmt_get, 'i', $id_pinjam);
mysqli_stmt_execute($stmt_get);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get));
mysqli_stmt_close($stmt_get);

if (!$data) {
    header('Location: ../peminjaman/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl_kembali_aktual = escape($_POST['tgl_kembali_aktual'] ?? date('Y-m-d'));

    if (empty($tgl_kembali_aktual)) {
        $error = 'Tanggal kembali aktual wajib diisi.';
    } elseif (strtotime($tgl_kembali_aktual) < strtotime($data['tgl_pinjam'])) {
        $error = 'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
    } else {
        $denda = hitungDenda($tgl_kembali_aktual, $data['tgl_harus_kembali']);

        // Transaksi database
        mysqli_begin_transaction($koneksi);
        try {
            // Update status peminjaman
            $stmt_upd = mysqli_prepare($koneksi,
                "UPDATE peminjaman SET status='dikembalikan', tgl_kembali_aktual=?, denda=?
                 WHERE id_peminjaman=?"
            );
            mysqli_stmt_bind_param($stmt_upd, 'sii',
                $tgl_kembali_aktual, $denda, $id_pinjam
            );
            mysqli_stmt_execute($stmt_upd);
            mysqli_stmt_close($stmt_upd);

            // Kembalikan stok buku
            $stmt_stok = mysqli_prepare($koneksi,
                "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?"
            );
            mysqli_stmt_bind_param($stmt_stok, 'i', $data['id_buku']);
            mysqli_stmt_execute($stmt_stok);
            mysqli_stmt_close($stmt_stok);

            mysqli_commit($koneksi);
            header('Location: index.php?pesan=berhasil');
            exit;
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $error = 'Kesalahan sistem: ' . $e->getMessage();
        }
    }
}

// Hitung preview denda
$tgl_preview   = $_POST['tgl_kembali_aktual'] ?? date('Y-m-d');
$denda_preview = hitungDenda($tgl_preview, $data['tgl_harus_kembali']);

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Proses Pengembalian</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Pengembalian</a></li>
                    <li class="breadcrumb-item active">Proses</li>
                </ol>
            </nav>
        </div>
        <a href="<?= $base_url ?>/modules/peminjaman/index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-3">
        <!-- Info Peminjaman -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-header"><i class="bi bi-info-circle me-1"></i>Info Peminjaman</div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted" style="width:45%">Anggota</td>
                            <td><strong><?= htmlspecialchars($data['nama_anggota']) ?></strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kode</td>
                            <td><?= htmlspecialchars($data['kode_anggota']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Buku</td>
                            <td><strong><?= htmlspecialchars($data['judul_buku']) ?></strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kode Buku</td>
                            <td><?= htmlspecialchars($data['kode_buku']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tgl Pinjam</td>
                            <td><?= date('d/m/Y', strtotime($data['tgl_pinjam'])) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Harus Kembali</td>
                            <td>
                                <?= date('d/m/Y', strtotime($data['tgl_harus_kembali'])) ?>
                                <?php if (strtotime($data['tgl_harus_kembali']) < time()): ?>
                                    <span class="badge badge-terlambat ms-1">Lewat Batas</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Pengembalian -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-header"><i class="bi bi-arrow-down-left-circle me-1"></i>Form Pengembalian</div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="id_pinjam" value="<?= $id_pinjam ?>">

                        <div class="mb-3">
                            <label class="form-label">Tanggal Kembali Aktual <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_kembali_aktual" class="form-control"
                                   data-tgl-harus="<?= $data['tgl_harus_kembali'] ?>"
                                   value="<?= $tgl_preview ?>" required>
                        </div>

                        <!-- Denda Preview -->
                        <div class="alert alert-<?= $denda_preview > 0 ? 'danger' : 'success' ?> mb-3">
                            <div id="denda-display">
                                <?php if ($denda_preview > 0):
                                    $hari_telat = (int)ceil((strtotime($tgl_preview) - strtotime($data['tgl_harus_kembali'])) / 86400);
                                ?>
                                    <span class="fw-600">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                        Terlambat <?= $hari_telat ?> hari — Denda: <strong><?= formatRupiah($denda_preview) ?></strong>
                                    </span>
                                <?php else: ?>
                                    <span class="fw-600">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Tepat waktu — Tidak ada denda
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Hidden field tanggal harus untuk JS -->
                        <span data-tgl-harus="<?= $data['tgl_harus_kembali'] ?>" style="display:none"></span>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-perpus">
                                <i class="bi bi-check-circle me-1"></i>Konfirmasi Pengembalian
                            </button>
                            <a href="<?= $base_url ?>/modules/peminjaman/index.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
