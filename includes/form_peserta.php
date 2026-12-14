<?php
// Form bersama untuk tambah.php dan edit.php
// Variabel: $d (data), $action_url, $tombol
$fas = ($d['fasilitas'] !== '') ? explode(', ', $d['fasilitas']) : [];
?>
<form action="<?= $action_url ?>" method="POST">
    <fieldset>
        <legend>Data Peserta</legend>

        <label for="kode_tiket">Kode Tiket</label>
        <input type="text" id="kode_tiket" name="kode_tiket" list="saran_kode" value="<?= htmlspecialchars($d['kode_tiket']) ?>" required>
        <datalist id="saran_kode">
            <option value="EVT-VIP-01">
            <option value="EVT-REG-02">
            <option value="EVT-STD-03">
        </datalist>

        <label for="nama_peserta">Nama Peserta</label>
        <input type="text" id="nama_peserta" name="nama_peserta" value="<?= htmlspecialchars($d['nama_peserta']) ?>" required>

        <label for="instansi">Instansi / Asal Kampus</label>
        <select id="instansi" name="instansi" required>
            <option value="">-- Pilih --</option>
            <?php foreach ($daftar_instansi as $ins): ?>
                <option value="<?= $ins ?>" <?= ($d['instansi'] === $ins) ? 'selected' : '' ?>><?= $ins ?></option>
            <?php endforeach; ?>
        </select>

        <label for="jumlah_tiket">Jumlah Tiket</label>
        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" value="<?= htmlspecialchars($d['jumlah_tiket']) ?>" required>

        <label for="tanggal_daftar">Tanggal Daftar</label>
        <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="<?= htmlspecialchars($d['tanggal_daftar']) ?>" required>

        <label for="jam_sesi">Jam Sesi</label>
        <input type="time" id="jam_sesi" name="jam_sesi" value="<?= htmlspecialchars(substr($d['jam_sesi'], 0, 5)) ?>" required>

        <input type="hidden" name="panitia" value="<?= htmlspecialchars($_SESSION['nama']) ?>">
    </fieldset>

    <fieldset>
        <legend>Jenis Peserta</legend>
        <label class="inline"><input type="radio" name="jenis_peserta" value="Mahasiswa" <?= ($d['jenis_peserta'] === 'Mahasiswa') ? 'checked' : '' ?> required> Mahasiswa</label>
        <label class="inline"><input type="radio" name="jenis_peserta" value="Umum" <?= ($d['jenis_peserta'] === 'Umum') ? 'checked' : '' ?>> Umum</label>
    </fieldset>

    <fieldset>
        <legend>Fasilitas Tambahan</legend>
        <label class="inline"><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak" <?= in_array('Sertifikat Cetak', $fas) ? 'checked' : '' ?>> Sertifikat Cetak</label>
        <label class="inline"><input type="checkbox" name="fasilitas[]" value="Modul Workshop" <?= in_array('Modul Workshop', $fas) ? 'checked' : '' ?>> Modul Workshop</label>
        <label class="inline"><input type="checkbox" name="fasilitas[]" value="Makan Siang" <?= in_array('Makan Siang', $fas) ? 'checked' : '' ?>> Makan Siang</label>
    </fieldset>

    <button type="submit" class="btn"><?= $tombol ?></button>
    <a href="index.php" class="btn btn-abu">Batal</a>
</form>
