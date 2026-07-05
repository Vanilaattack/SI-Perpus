<?php
/**
 * modules/buku/tambah.php — Tambah Buku
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Tambah Buku';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_buku    = escape($_POST['kode_buku'] ?? '');
    $judul_buku   = escape($_POST['judul_buku'] ?? '');
    $pengarang    = escape($_POST['pengarang'] ?? '');
    $penerbit     = escape($_POST['penerbit'] ?? '');
    $tahun_terbit = escape($_POST['tahun_terbit'] ?? '');
    $stok         = (int)($_POST['stok'] ?? 0);
    $deskripsi    = escape($_POST['deskripsi'] ?? '');

    if (empty($kode_buku) || empty($judul_buku) || empty($pengarang)) {
        $error = 'Kode buku, judul, dan pengarang wajib diisi.';
    } else {
        // Cek duplikat kode
        $stmt_cek = mysqli_prepare($koneksi, "SELECT id_buku FROM buku WHERE kode_buku = ?");
        mysqli_stmt_bind_param($stmt_cek, 's', $kode_buku);
        mysqli_stmt_execute($stmt_cek);
        mysqli_stmt_store_result($stmt_cek);
        if (mysqli_stmt_num_rows($stmt_cek) > 0) {
            $error = 'Kode buku sudah digunakan. Gunakan kode lain.';
            mysqli_stmt_close($stmt_cek);
        } else {
            mysqli_stmt_close($stmt_cek);
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO buku (kode_buku, judul_buku, pengarang, penerbit, tahun_terbit, stok, deskripsi)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, 'sssssid',
                $kode_buku, $judul_buku, $pengarang, $penerbit, $tahun_terbit, $stok, $deskripsi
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
    }
}

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Tambah Buku</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Buku</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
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
            <i class="bi bi-book me-1"></i>Form Tambah Buku
        </div>
        <div class="card-body p-4">
            <form method="POST" id="form-buku">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Kode Buku <span class="text-danger">*</span></label>
                        <input type="text" name="kode_buku" class="form-control"
                               placeholder="Contoh: BK-001"
                               value="<?= htmlspecialchars($_POST['kode_buku'] ?? '') ?>" required>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul_buku" class="form-control"
                               placeholder="Masukkan judul buku"
                               value="<?= htmlspecialchars($_POST['judul_buku'] ?? '') ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pengarang <span class="text-danger">*</span></label>
                        <input type="text" name="pengarang" class="form-control"
                               placeholder="Nama pengarang"
                               value="<?= htmlspecialchars($_POST['pengarang'] ?? '') ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control"
                               placeholder="Nama penerbit"
                               value="<?= htmlspecialchars($_POST['penerbit'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control"
                               placeholder="<?= date('Y') ?>" min="1900" max="<?= date('Y') ?>"
                               value="<?= htmlspecialchars($_POST['tahun_terbit'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control"
                               min="0" value="<?= (int)($_POST['stok'] ?? 1) ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi / Sinopsis</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                                  placeholder="Opsional"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-perpus">
                        <i class="bi bi-save me-1"></i>Simpan Buku
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
