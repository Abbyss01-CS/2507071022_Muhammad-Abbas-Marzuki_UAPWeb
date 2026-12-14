<?php
require 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit;
}

$cari = trim($_GET['cari'] ?? '');
$f_jenis = $_GET['jenis'] ?? '';
$f_instansi = $_GET['instansi'] ?? '';

// Query dengan pencarian + filter (bonus)
$sql = "SELECT * FROM peserta_event WHERE (nama_peserta LIKE ? OR kode_tiket LIKE ?)";
$like = "%" . $cari . "%";
$tipe = "ss";
$param = [$like, $like];

if ($f_jenis !== '') {
    $sql .= " AND jenis_peserta = ?";
    $tipe .= "s";
    $param[] = $f_jenis;
}
if ($f_instansi !== '') {
    $sql .= " AND instansi = ?";
    $tipe .= "s";
    $param[] = $f_instansi;
}
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $tipe, ...$param);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$judul_halaman = "Data Peserta";
include 'includes/header.php';
?>

<section>
    <h2>Data Peserta</h2>

    <form action="index.php" method="GET" class="form-cari">
        <fieldset>
            <legend>Pencarian &amp; Filter</legend>
            <input type="search" name="cari" placeholder="Cari nama / kode tiket" value="<?= htmlspecialchars($cari) ?>">
            <select name="jenis">
                <option value="">Semua Jenis</option>
                <option value="Mahasiswa" <?= ($f_jenis === 'Mahasiswa') ? 'selected' : '' ?>>Mahasiswa</option>
                <option value="Umum" <?= ($f_jenis === 'Umum') ? 'selected' : '' ?>>Umum</option>
            </select>
            <select name="instansi">
                <option value="">Semua Instansi</option>
                <?php foreach ($daftar_instansi as $ins): ?>
                    <option value="<?= $ins ?>" <?= ($f_instansi === $ins) ? 'selected' : '' ?>><?= $ins ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Cari</button>
            <a href="index.php" class="btn btn-abu">Reset</a>
        </fieldset>
    </form>

    <table class="data">
        <thead>
            <tr>
                <th>No</th><th>Kode Tiket</th><th>Nama</th><th>Instansi</th><th>Tiket</th>
                <th>Jenis</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
            <tr>
                <td><?= nomor_urut() ?></td>
                <td><?= htmlspecialchars($row['kode_tiket']) ?></td>
                <td><?= htmlspecialchars($row['nama_peserta']) ?></td>
                <td><?= htmlspecialchars($row['instansi']) ?></td>
                <td><?= $row['jumlah_tiket'] ?></td>
                <td><?= htmlspecialchars($row['jenis_peserta']) ?></td>
                <td><?= htmlspecialchars($row['fasilitas']) ?></td>
                <td><?= $row['tanggal_daftar'] ?></td>
                <td><?= substr($row['jam_sesi'], 0, 5) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-kecil">Edit</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-kecil btn-merah btn-hapus">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if (mysqli_num_rows($hasil) === 0): ?>
            <tr><td colspan="10">Data tidak ditemukan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include 'includes/footer.php'; ?>
