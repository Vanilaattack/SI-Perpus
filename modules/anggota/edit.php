<?php
/**
 * modules/anggota/edit.php — Edit Data Anggota
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Edit Anggota';
$error = '';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    header('Location: index.php');
    exit;
}

// Ambil data
$stmt_get = mysqli_prepare($koneksi, "SELECT * FROM anggota WHERE id_anggota = ?");
mysqli_stmt_bind_param($stmt_get, 'i', $id);
mysqli_stmt_execute($stmt_get);
$result = mysqli_stmt_get_result($stmt_get);
$anggota = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt_get);

if (!$anggota) {
    header('Location: index.php?pesan=gagal');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_anggota = escape($_POST['nama_anggota'] ?? '');
    $alamat       = escape($_POST['alamat'] ?? '');
    $no_telp      = escape($_POST['no_telp'] ?? '');
    $tgl_daftar   = escape($_POST['tgl_daftar'] ?? $anggota['tgl_daftar']);

    if (empty($nama_anggota) || empty($alamat)) {
        $error = 'Nama dan alamat wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE anggota SET nama_anggota=?, alamat=?, no_telp=?, tgl_daftar=? WHERE id_anggota=?"
        );
        mysqli_stmt_bind_param($stmt, 'ssssi',
            $nama_anggota, $alamat, $no_telp, $tgl_daftar, $id
        );
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?pesan=berhasil');
            exit;
        } else {
            $error = 'Gagal menyimpan: ' . mysqli_error($koneksi);
        }
        mysqli_stmt_close($stmt);
    }
    // Refresh data tampil di form setelah error
    $anggota['nama_anggota'] = $_POST['nama_anggota'];
    $anggota['alamat']       = $_POST['alamat'];
    $anggota['no_telp']      = $_POST['no_telp'];
    $anggota['tgl_daftar']   = $_POST['tgl_daftar'];
}

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Edit Anggota</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Anggota</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-x-circle-fill me-2"></i><?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil me-1"></i>Form Edit Anggota
        </div>
        <div class="card-body p-4">
            <!-- Info kode (readonly) -->
            <div class="alert alert-success mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill"></i>
                <span>
                    Kode Anggota: <strong><?= htmlspecialchars($anggota['kode_anggota']) ?></strong>
                    &mdash; Kategori: <strong><?= htmlspecialchars($anggota['kategori']) ?></strong>
                    (tidak dapat diubah)
                </span>
            </div>

            <form method="POST" id="form-anggota">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Anggota <span class="text-danger">*</span></label>
                        <input type="text" name="nama_anggota" class="form-control"
                               value="<?= htmlspecialchars($anggota['nama_anggota']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control"
                               value="<?= htmlspecialchars($anggota['no_telp'] ?? '') ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($anggota['alamat']) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Daftar</label>
                        <input type="date" name="tgl_daftar" class="form-control"
                               value="<?= $anggota['tgl_daftar'] ?>">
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
