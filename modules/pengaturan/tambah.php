<?php
/**
 * modules/pengaturan/tambah.php — Tambah Petugas
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

if ($_SESSION['level'] !== 'admin') {
    header('Location: ../../dashboard.php');
    exit;
}

$page_title = 'Tambah Petugas';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_petugas = escape($_POST['nama_petugas'] ?? '');
    $username     = escape($_POST['username'] ?? '');
    $password     = $_POST['password'] ?? '';
    $level        = escape($_POST['level'] ?? 'petugas');

    if (empty($nama_petugas) || empty($username) || empty($password)) {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        // Cek duplikat username
        $stmt_cek = mysqli_prepare($koneksi, "SELECT id_petugas FROM petugas WHERE username = ?");
        mysqli_stmt_bind_param($stmt_cek, 's', $username);
        mysqli_stmt_execute($stmt_cek);
        mysqli_stmt_store_result($stmt_cek);
        $exists = mysqli_stmt_num_rows($stmt_cek) > 0;
        mysqli_stmt_close($stmt_cek);

        if ($exists) {
            $error = 'Username sudah digunakan. Pilih username lain.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = mysqli_prepare($koneksi,
                "INSERT INTO petugas (nama_petugas, username, password, level) VALUES (?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, 'ssss', $nama_petugas, $username, $hashed, $level);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header('Location: index.php?pesan=berhasil');
                exit;
            }
            $error = 'Gagal: ' . mysqli_error($koneksi);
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
            <h4 class="page-title">Tambah Petugas</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Pengaturan</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:520px;">
        <div class="card-header"><i class="bi bi-person-plus me-1"></i>Form Tambah Petugas</div>
        <div class="card-body p-4">
            <form method="POST" id="form-petugas">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_petugas" class="form-control"
                           placeholder="Masukkan nama lengkap"
                           value="<?= htmlspecialchars($_POST['nama_petugas'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control"
                           placeholder="Minimal 4 karakter"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password" id="inp-pass" class="form-control"
                               placeholder="Minimal 6 karakter" required>
                        <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePass('inp-pass','eye1')">
                            <i class="bi bi-eye" id="eye1"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Level <span class="text-danger">*</span></label>
                    <select name="level" class="form-select" required>
                        <option value="petugas" <?= (($_POST['level'] ?? '') === 'petugas') ? 'selected' : '' ?>>Petugas</option>
                        <option value="admin"   <?= (($_POST['level'] ?? '') === 'admin')   ? 'selected' : '' ?>>Admin</option>
                    </select>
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

</div><!-- /#main-content -->

<script>
function togglePass(id, iconId) {
    const inp  = document.getElementById(id);
    const icon = document.getElementById(iconId);
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>

<?php require_once '../../includes/footer.php'; ?>
