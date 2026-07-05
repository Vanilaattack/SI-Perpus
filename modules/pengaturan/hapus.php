<?php
/**
 * modules/pengaturan/hapus.php — Hapus Petugas
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

if ($_SESSION['level'] !== 'admin') {
    header('Location: ../../dashboard.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id === 0 || $id === (int)$_SESSION['id_petugas']) {
    // Tidak boleh hapus diri sendiri
    header('Location: index.php?pesan=gagal');
    exit;
}

// Pastikan minimal 1 admin tersisa
$stmt_cek = mysqli_prepare($koneksi,
    "SELECT COUNT(*) FROM petugas WHERE level='admin' AND id_petugas != ?"
);
mysqli_stmt_bind_param($stmt_cek, 'i', $id);
mysqli_stmt_execute($stmt_cek);
$res = mysqli_stmt_get_result($stmt_cek);
$sisa_admin = mysqli_fetch_row($res)[0];
mysqli_stmt_close($stmt_cek);

// Cek apakah target adalah admin
$stmt_lvl = mysqli_prepare($koneksi, "SELECT level FROM petugas WHERE id_petugas=?");
mysqli_stmt_bind_param($stmt_lvl, 'i', $id);
mysqli_stmt_execute($stmt_lvl);
$target = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_lvl));
mysqli_stmt_close($stmt_lvl);

if ($target && $target['level'] === 'admin' && $sisa_admin === 0) {
    header('Location: index.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM petugas WHERE id_petugas = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?pesan=hapus');
} else {
    header('Location: index.php?pesan=gagal');
}
mysqli_stmt_close($stmt);
exit;
?>
