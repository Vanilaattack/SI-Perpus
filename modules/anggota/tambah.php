<?php
/**
 * modules/anggota/tambah.php — Tambah Anggota baru + Auto-numbering kode
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Tambah Anggota';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_anggota = escape($_POST['nama_anggota'] ?? '');
    $kategori     = escape($_POST['kategori'] ?? '');
    $alamat       = escape($_POST['alamat'] ?? '');
    $no_telp      = escape($_POST['no_telp'] ?? '');
    $tgl_daftar   = escape($_POST['tgl_daftar'] ?? date('Y-m-d'));

    if (empty($nama_anggota) || empty($kategori) || empty($alamat)) {
        $error = 'Nama, kategori, dan alamat wajib diisi.';
    } else {
        // ---- Auto-numbering kode anggota ----
        if ($kategori === 'Pelajar') {
            $prefix = 'ANG';
        } else {
            $prefix = 'NON';
        }

        $stmt_kode = mysqli_prepare($koneksi,
            "SELECT kode_anggota FROM anggota WHERE kategori = ? ORDER BY id_anggota DESC LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt_kode, 's', $kategori);
        mysqli_stmt_execute($stmt_kode);
        $res_kode = mysqli_stmt_get_result($stmt_kode);
        $last = mysqli_fetch_assoc($res_kode);
        mysqli_stmt_close($stmt_kode);

        if ($last) {
            // Ambil angka di belakang: ANG-005 → 5
            $angka = (int) substr($last['kode_anggota'], -3);
            $angka++;
        } else {
            $angka = 1;
        }

        $kode_anggota = $prefix . '-' . str_pad($angka, 3, '0', STR_PAD_LEFT);

        // Simpan
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO anggota (kode_anggota, nama_anggota, kategori, alamat, no_telp, tgl_daftar)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'ssssss',
            $kode_anggota, $nama_anggota, $kategori, $alamat, $no_telp, $tgl_daftar
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?pesan=berhasil');
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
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
            <h4 class="page-title">Tambah Anggota</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Anggota</a></li>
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
            <i class="bi bi-person-plus me-1"></i>Form Tambah Anggota
        </div>
        <div class="card-body p-4">
            <form method="POST" id="form-anggota">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kategori Anggota <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Pelajar"    <?= (($_POST['kategori'] ?? '') === 'Pelajar')    ? 'selected' : '' ?>>
                                Pelajar (Kode: ANG-xxx)
                            </option>
                            <option value="Non-Pelajar" <?= (($_POST['kategori'] ?? '') === 'Non-Pelajar') ? 'selected' : '' ?>>
                                Non-Pelajar (Kode: NON-xxx)
                            </option>
                        </select>
                        <div class="form-text text-muted">
                            Kode anggota akan digenerate otomatis sesuai kategori.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Anggota <span class="text-danger">*</span></label>
                        <input type="text" name="nama_anggota" class="form-control"
                               placeholder="Masukkan nama lengkap"
                               value="<?= htmlspecialchars($_POST['nama_anggota'] ?? '') ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="2"
                                  placeholder="Masukkan alamat lengkap" required><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control"
                               placeholder="Contoh: 081234567890"
                               value="<?= htmlspecialchars($_POST['no_telp'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Daftar</label>
                        <input type="date" name="tgl_daftar" class="form-control"
                               value="<?= $_POST['tgl_daftar'] ?? date('Y-m-d') ?>">
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-perpus">
                        <i class="bi bi-save me-1"></i>Simpan Anggota
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
