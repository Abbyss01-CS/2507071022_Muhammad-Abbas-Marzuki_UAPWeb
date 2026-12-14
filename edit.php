<?php
require 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

// Ambil data lama berdasarkan $_GET['id']
$stmt = mysqli_prepare($conn, "SELECT * FROM peserta_event WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$d = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$d) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_tiket'] ?? '');
    $nama = trim($_POST['nama_peserta'] ?? '');
    $instansi = $_POST['instansi'] ?? '';
    $jumlah = (int) ($_POST['jumlah_tiket'] ?? 0);
    $jenis = $_POST['jenis_peserta'] ?? '';
    $fasilitas = implode(", ", $_POST['fasilitas'] ?? []);
    $tanggal = $_POST['tanggal_daftar'] ?? '';
    $jam = $_POST['jam_sesi'] ?? '';

    if ($kode === '' || $nama === '' || $instansi === '' || $jumlah < 1 || $jenis === '' || $tanggal === '' || $jam === '') {
        $error = "Semua kolom wajib diisi dengan benar.";
        $d = ['kode_tiket' => $kode, 'nama_peserta' => $nama, 'instansi' => $instansi, 'jumlah_tiket' => $jumlah,
              'jenis_peserta' => $jenis, 'fasilitas' => $fasilitas, 'tanggal_daftar' => $tanggal, 'jam_sesi' => $jam];
    } else {
        $up = mysqli_prepare($conn, "UPDATE peserta_event SET kode_tiket=?, nama_peserta=?, instansi=?, jumlah_tiket=?, jenis_peserta=?, fasilitas=?, tanggal_daftar=?, jam_sesi=? WHERE id=?");
        mysqli_stmt_bind_param($up, "sssissssi", $kode, $nama, $instansi, $jumlah, $jenis, $fasilitas, $tanggal, $jam, $id);
        mysqli_stmt_execute($up);
        header("Location: index.php");
        exit;
    }
}

$judul_halaman = "Edit Peserta";
$action_url = "edit.php?id=" . $id;
$tombol = "Simpan Perubahan";
include 'includes/header.php';
?>

<section class="card">
    <h2>Edit Peserta</h2>
    <?php if ($error): ?><p class="alert alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php include 'includes/form_peserta.php'; ?>
</section>

<?php include 'includes/footer.php'; ?>
