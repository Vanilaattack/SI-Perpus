<?php
// config/koneksi.php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_si_perpus2";

$koneksi = mysqli_connect($host, $user, $password);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$database_candidates = ["db_si_perpus2", "db_si_perpus"];
$database_selected = null;

foreach ($database_candidates as $candidate) {
    if (mysqli_select_db($koneksi, $candidate)) {
        $database_selected = $candidate;
        break;
    }
}

if (!$database_selected) {
    die("Database tidak ditemukan. Pastikan database SI-PERPUS telah dibuat.");
}

$database = $database_selected;
mysqli_set_charset($koneksi, "utf8");

// Helper: escape untuk mencegah SQL Injection & XSS sederhana
function escape($data) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, htmlspecialchars(trim($data)));
}

// Helper: hitung denda (Rp 1.000 / hari keterlambatan)
function hitungDenda($tgl_kembali, $tgl_seharusnya) {
    $selisih = strtotime($tgl_kembali) - strtotime($tgl_seharusnya);
    if ($selisih <= 0) {
        return 0;
    }
    $hari = ceil($selisih / (60 * 60 * 24));
    return $hari * 1000;
}

// Helper: format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
