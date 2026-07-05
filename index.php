<?php
/**
 * index.php — Login SI-PERPUS
 */
session_start();
if (isset($_SESSION['id_petugas'])) {
    header('Location: dashboard.php'); exit;
}

require_once 'config/koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = escape($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM petugas WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $petugas = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($petugas && password_verify($password, $petugas['password'])) {
            $_SESSION['id_petugas']   = $petugas['id_petugas'];
            $_SESSION['nama_petugas'] = $petugas['nama_petugas'];
            $_SESSION['username']     = $petugas['username'];
            $_SESSION['level']        = $petugas['level'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SI-PERPUS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <!-- Header -->
        <div class="login-header">
            <div class="logo-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <h4>SI-PERPUS</h4>
            <p>Sistem Informasi Perpustakaan</p>
        </div>

        <!-- Body -->
        <div class="login-body">

            <p class="mb-3" style="font-size:0.855rem;color:#5f7a8a;">
                Masuk dengan akun petugas Anda.
            </p>

            <?php if ($error): ?>
                <div class="alert alert-danger mb-3" style="font-size:0.835rem;">
                    <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="form-login">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Username"
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                               autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" id="inp-password"
                               class="form-control" placeholder="Password"
                               autocomplete="current-password" required>
                        <button type="button" class="input-group-text"
                                style="cursor:pointer;background:white;border-left:none;"
                                onclick="togglePassword()">
                            <i class="bi bi-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>

            <p class="text-center mt-4 mb-0" style="font-size:0.775rem;color:#94B4C1;">
                Lupa password? Hubungi administrator.
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const inp  = document.getElementById('inp-password');
    const icon = document.getElementById('eye-icon');
    inp.type   = inp.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye-slash');
}
</script>
</body>
</html>
