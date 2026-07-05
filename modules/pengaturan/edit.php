<?php
/**
 * modules/pengaturan/edit.php — Edit Petugas
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

// Admin bisa edit semua, petugas hanya bisa edit diri sendiri
$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

if ($_SESSION['level'] !== 'admin' && $id !== (int)$_SESSION['id_petugas']) {
    header('Location: ../../dashboard.php');
    exit;
}

$page_title = 'Edit Petugas';
$error = '';

$stmt_get = mysqli_prepare($koneksi, "SELECT * FROM petugas WHERE id_petugas = ?");
mysqli_stmt_bind_param($stmt_get, 'i', $id);
mysqli_stmt_execute($stmt_get);
$petugas = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get));
mysqli_stmt_close($stmt_get);
if (!$petugas) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_petugas = escape($_POST['nama_petugas'] ?? '');
    $password     = $_POST['password'] ?? '';
    $level        = escape($_POST['level'] ?? $petugas['level']);

    if (empty($nama_petugas)) {
        $error = 'Nama tidak boleh kosong.';
    } elseif (!empty($password) && strlen($password) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } else {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = mysqli_prepare($koneksi,
                "UPDATE petugas SET nama_petugas=?, password=?, level=? WHERE id_petugas=?"
            );
            mysqli_stmt_bind_param($stmt, 'sssi', $nama_petugas, $hashed, $level, $id);
        } else {
            $stmt = mysqli_prepare($koneksi,
                "UPDATE petugas SET nama_petugas=?, level=? WHERE id_petugas=?"
            );
            mysqli_stmt_bind_param($stmt, 'ssi', $nama_petugas, $level, $id);
        }

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            // Update session nama jika edit diri sendiri
            if ($id === (int)$_SESSION['id_petugas']) {
                $_SESSION['nama_petugas'] = $nama_petugas;
                $_SESSION['level']        = $level;
            }
            header('Location: index.php?pesan=berhasil');
            exit;
        }
        $error = 'Gagal: ' . mysqli_error($koneksi);
        mysqli_stmt_close($stmt);
    }
    $petugas['nama_petugas'] = $_POST['nama_petugas'];
    $petugas['level']        = $_POST['level'];
}

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Edit Petugas</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Pengaturan</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:520px;">
        <div class="card-header"><i class="bi bi-pencil me-1"></i>Form Edit — <?= htmlspecialchars($petugas['username']) ?></div>
        <div class="card-body p-4">
            <form method="POST" id="form-petugas">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control bg-light" readonly
                           value="<?= htmlspecialchars($petugas['username']) ?>">
                    <div class="form-text">Username tidak dapat diubah.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_petugas" class="form-control"
                           value="<?= htmlspecialchars($petugas['nama_petugas']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <div class="input-group">
                        <input type="password" name="password" id="inp-pass" class="form-control"
                               placeholder="Kosongkan jika tidak ingin mengubah">
                        <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePass('inp-pass','eye1')">
                            <i class="bi bi-eye" id="eye1"></i>
                        </button>
                    </div>
                </div>
                <?php if ($_SESSION['level'] === 'admin'): ?>
                    <div class="mb-4">
                        <label class="form-label">Level</label>
                        <select name="level" class="form-select">
                            <option value="petugas" <?= $petugas['level'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                            <option value="admin"   <?= $petugas['level'] === 'admin'   ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="level" value="<?= htmlspecialchars($petugas['level']) ?>">
                <?php endif; ?>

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
