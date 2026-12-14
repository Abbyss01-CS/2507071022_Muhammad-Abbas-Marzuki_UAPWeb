<?php $sudah_login = isset($_SESSION['id']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman ?? NAMA_EVENT) ?> - <?= NAMA_EVENT ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="brand">
        <img src="assets/logo.svg" alt="Logo SIM-EVENT" width="44" height="44">
        <div>
            <h1><?= NAMA_EVENT ?></h1>
            <p>Pendaftaran Peserta Seminar &amp; Workshop</p>
        </div>
    </div>
    <?php if ($sudah_login): ?>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Data Peserta</a>
        <a href="tambah.php">Tambah Peserta</a>
        <a href="logout.php" class="keluar">Logout (<?= htmlspecialchars($_SESSION['nama']) ?>)</a>
    </nav>
    <?php endif; ?>
</header>
<main class="container">
