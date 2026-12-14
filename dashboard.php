<?php
require 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit;
}

$total_peserta = ambil_angka("SELECT COUNT(*) FROM peserta_event");
$total_tiket = ambil_angka("SELECT COALESCE(SUM(jumlah_tiket), 0) FROM peserta_event");
$total_mhs = ambil_angka("SELECT COUNT(*) FROM peserta_event WHERE jenis_peserta = 'Mahasiswa'");
$total_umum = ambil_angka("SELECT COUNT(*) FROM peserta_event WHERE jenis_peserta = 'Umum'");

$judul_halaman = "Dashboard";
include 'includes/header.php';
?>

<section>
    <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?></h2>
    <p>Dashboard pengelolaan pendaftaran peserta <?= NAMA_EVENT ?>. Lihat juga <a href="#aturan-acara">ketentuan acara</a> atau kunjungi <a href="https://www.unila.ac.id" target="_blank">situs Unila</a>.</p>
</section>

<section class="ringkasan">
    <div class="card"><span class="badge">Total</span><h3>Peserta</h3><p class="angka"><?= $total_peserta ?></p></div>
    <div class="card"><span class="badge">Total</span><h3>Tiket</h3><p class="angka"><?= $total_tiket ?></p></div>
    <div class="card"><span class="badge">Aktif</span><h3>Mahasiswa</h3><p class="angka"><?= $total_mhs ?></p></div>
    <div class="card"><span class="badge">Aktif</span><h3>Umum</h3><p class="angka"><?= $total_umum ?></p></div>
</section>

<section>
    <aside class="kotak-info" id="aturan-acara">
        <h3>Ketentuan Acara</h3>
        <p>Alur registrasi ulang peserta:</p>
        <ol class="daftar">
            <li>Datang 30 menit sebelum sesi dimulai</li>
            <li>Tunjukkan kode tiket kepada panitia</li>
            <li>Isi daftar hadir</li>
            <li>Terima fasilitas yang dipilih</li>
        </ol>
    </aside>

    <article class="kotak-info">
        <h3>Daftar Sesi Workshop</h3>
        <ul class="daftar">
            <?php foreach ($daftar_sesi as $sesi): ?>
                <li><?= $sesi ?></li>
            <?php endforeach; ?>
        </ul>
    </article>
    <div class="clear"></div>
</section>

<section>
    <h3>Rundown Acara</h3>
    <table class="rundown">
        <thead>
            <tr>
                <th rowspan="2">Hari</th>
                <th colspan="2">Sesi</th>
                <th rowspan="2">Lokasi</th>
            </tr>
            <tr>
                <th>Sesi Pagi</th>
                <th>Sesi Siang</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Hari ke-1</td>
                <td>Seminar Nasional AI</td>
                <td>Workshop Web Modern</td>
                <td>Aula Gedung G</td>
            </tr>
            <tr>
                <td>Hari ke-2</td>
                <td>Workshop Keamanan Siber</td>
                <td>Kompetisi UI/UX</td>
                <td>Lab Komputer 1 &amp; 2</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Catatan: Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai.</td>
            </tr>
        </tfoot>
    </table>
</section>

<?php include 'includes/footer.php'; ?>
