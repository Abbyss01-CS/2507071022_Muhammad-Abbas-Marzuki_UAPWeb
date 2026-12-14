<?php
// Koneksi database & pengaturan dasar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konstanta
const NAMA_EVENT = "SIM-EVENT";
define('PENYELENGGARA', 'Himpunan Mahasiswa Jurusan Ilmu Komputer');

// Array daftar instansi dan sesi
$daftar_instansi = ["Universitas Lampung", "Institut Teknologi Sumatera", "Universitas Bandar Lampung", "Umum / Lainnya"];
$daftar_sesi = ["Seminar Nasional AI", "Workshop Web Modern", "Workshop Keamanan Siber", "Kompetisi UI/UX"];

$conn = mysqli_connect("localhost", "root", "", "db_uap_simevent");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi 1: variable scope global (memakai $conn di luar fungsi)
function ambil_angka($sql)
{
    global $conn;
    $hasil = mysqli_query($conn, $sql);
    $baris = mysqli_fetch_row($hasil);
    return (int) ($baris[0] ?? 0);
}

// Fungsi 2: variable scope static (nomor urut otomatis tabel)
function nomor_urut()
{
    static $no = 0;
    $no++;
    return $no;
}
