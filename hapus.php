<?php
require 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit;
}

// Konfirmasi dilakukan di sisi klien (assets/script.js) sebelum link ini dibuka
$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM peserta_event WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php");
exit;
