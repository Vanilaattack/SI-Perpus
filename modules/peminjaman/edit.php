<?php
/**
 * modules/peminjaman/edit.php — Edit tanggal harus kembali (jika masih dipinjam)
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Edit Peminjaman';
$error = '';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

$stmt_get = mysqli_prepare($koneksi,
    "SELECT p.*, a.nama_anggota, b.judul_buku FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b    ON p.id_buku    = b.id_buku
     WHERE p.id_peminjaman = ?"
);
mysqli_stmt_bind_param($stmt_get, 'i', $id);
mysqli_stmt_execute($stmt_get);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get));
mysqli_stmt_close($stmt_get);

if (!$data || $data['status'] !== 'dipinjam') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl_harus_kembali = escape($_POST['tgl_harus_kembali'] ?? '');
    if (empty($tgl_harus_kembali)) {
        $error = 'Tanggal harus kembali wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE peminjaman SET tgl_harus_kembali=? WHERE id_peminjaman=?"
        );
        mysqli_stmt_bind_param($stmt, 'si', $tgl_harus_kembali, $id);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?pesan=berhasil');
            exit;
        }
        $error = 'Gagal: ' . mysqli_error($koneksi);
        mysqli_stmt_close($stmt);
    }
}

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Edit Peminjaman</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Peminjaman</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:500px;">
        <div class="card-header"><i class="bi bi-pencil me-1"></i>Perpanjang / Edit Peminjaman</div>
        <div class="card-body p-4">
            <div class="alert alert-success mb-3">
                <strong><?= htmlspecialchars($data['nama_anggota']) ?></strong> — <?= htmlspecialchars($data['judul_buku']) ?>
            </div>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" class="form-control" readonly value="<?= $data['tgl_pinjam'] ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Harus Dikembalikan <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_harus_kembali" class="form-control"
                           value="<?= $data['tgl_harus_kembali'] ?>" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-perpus">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
