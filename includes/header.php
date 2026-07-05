<?php
/**
 * includes/header.php
 * Komponen <head> HTML — dynamic base_url agar CSS/JS tidak broken
 * dari dalam folder modules/ yang lebih dalam.
 */

// Deteksi base_url secara dinamis
$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'];
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

// Normalisasi: cari root SI-Perpus
// Strategi: telusuri path sampai menemukan segmen 'SI-Perpus'
$parts    = explode('/', trim($scriptDir, '/'));
$rootParts = [];
foreach ($parts as $part) {
    $rootParts[] = $part;
    if (strtolower($part) === 'si-perpus') {
        break;
    }
}
$basePath = '/' . implode('/', $rootParts);
$base_url = $protocol . '://' . $host . $basePath;

// Pastikan tidak ada slash ganda
$base_url = rtrim($base_url, '/');

// Judul halaman bisa di-set sebelum include header
if (!isset($page_title)) {
    $page_title = 'SI-PERPUS';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> — SI-PERPUS</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>
