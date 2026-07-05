<?php
/**
 * modules/buku/edit.php — Edit Buku
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Edit Buku';
$error = '';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

$stmt_get = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($stmt_get, 'i', $id);
mysqli_stmt_execute($stmt_get);
$buku = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get));
mysqli_stmt_close($stmt_get);
if (!$buku) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul_buku   = escape($_POST['judul_buku'] ?? '');
    $pengarang    = escape($_POST['pengarang'] ?? '');
    $penerbit     = escape($_POST['penerbit'] ?? '');
    $tahun_terbit = escape($_POST['tahun_terbit'] ?? '');
    $stok         = (int)($_POST['stok'] ?? 0);
    $deskripsi    = escape($_POST['deskripsi'] ?? '');

    if (empty($judul_buku) || empty($pengarang)) {
        $error = 'Judul dan pengarang wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE buku SET judul_buku=?, pengarang=?, penerbit=?, tahun_terbit=?, stok=?, deskripsi=?
             WHERE id_buku=?"
        );
        mysqli_stmt_bind_param($stmt, 'ssssidi',
            $judul_buku, $pengarang, $penerbit, $tahun_terbit, $stok, $deskripsi, $id
        );
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?pesan=berhasil');
            exit;
        }
        $error = 'Gagal: ' . mysqli_error($koneksi);
        mysqli_stmt_close($stmt);
    }
    $buku = array_merge($buku, $_POST);
}

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Edit Buku</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Buku</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header"><i class="bi bi-pencil me-1"></i>Form Edit Buku — <code><?= htmlspecialchars($buku['kode_buku']) ?></code></div>
        <div class="card-body p-4">
            <form method="POST" id="form-buku">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul_buku" class="form-control"
                               value="<?= htmlspecialchars($buku['judul_buku']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" min="0"
                               value="<?= (int)$buku['stok'] ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pengarang <span class="text-danger">*</span></label>
                        <input type="text" name="pengarang" class="form-control"
                               value="<?= htmlspecialchars($buku['pengarang']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control"
                               value="<?= htmlspecialchars($buku['penerbit'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control"
                               min="1900" max="<?= date('Y') ?>"
                               value="<?= htmlspecialchars($buku['tahun_terbit'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($buku['deskripsi'] ?? '') ?></textarea>
                    </div>
                </div>
                <hr class="my-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-perpus">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
