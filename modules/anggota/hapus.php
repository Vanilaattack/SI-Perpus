<?php
/**
 * modules/anggota/hapus.php — Hapus Anggota
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    header('Location: index.php');
    exit;
}

// Cek apakah anggota masih punya peminjaman aktif
$stmt_cek = mysqli_prepare($koneksi,
    "SELECT COUNT(*) FROM peminjaman WHERE id_anggota = ? AND status = 'dipinjam'"
);
mysqli_stmt_bind_param($stmt_cek, 'i', $id);
mysqli_stmt_execute($stmt_cek);
$res = mysqli_stmt_get_result($stmt_cek);
$aktif = mysqli_fetch_row($res)[0];
mysqli_stmt_close($stmt_cek);

if ($aktif > 0) {
    header('Location: index.php?pesan=masih_pinjam');
    exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM anggota WHERE id_anggota = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?pesan=hapus');
} else {
    header('Location: index.php?pesan=gagal');
}
mysqli_stmt_close($stmt);
exit;
?>
