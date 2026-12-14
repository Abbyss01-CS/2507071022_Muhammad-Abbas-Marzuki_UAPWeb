<?php
require 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit;
}

$error = '';
$d = ['kode_tiket' => '', 'nama_peserta' => '', 'instansi' => '', 'jumlah_tiket' => '1',
      'jenis_peserta' => 'Mahasiswa', 'fasilitas' => '', 'tanggal_daftar' => date('Y-m-d'), 'jam_sesi' => ''];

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
        $stmt = mysqli_prepare($conn, "INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssissss", $kode, $nama, $instansi, $jumlah, $jenis, $fasilitas, $tanggal, $jam);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}

$judul_halaman = "Tambah Peserta";
$action_url = "tambah.php";
$tombol = "Simpan";
include 'includes/header.php';
?>

<section class="card">
    <h2>Tambah Peserta</h2>
    <?php if ($error): ?><p class="alert alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php include 'includes/form_peserta.php'; ?>
</section>

<?php include 'includes/footer.php'; ?>
