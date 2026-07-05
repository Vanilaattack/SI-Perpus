<?php
/**
 * modules/pengembalian/edit.php — redirect ke lihat (pengembalian tidak diedit)
 */
session_start();
$id = (int)($_GET['id'] ?? 0);
header('Location: lihat.php?id=' . $id);
exit;
?>
