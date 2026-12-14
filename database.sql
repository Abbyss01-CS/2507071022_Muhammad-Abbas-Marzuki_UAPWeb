CREATE DATABASE IF NOT EXISTS db_uap_simevent;
USE db_uap_simevent;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS peserta_event (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_tiket VARCHAR(20),
    nama_peserta VARCHAR(100),
    instansi VARCHAR(100),
    jumlah_tiket INT,
    jenis_peserta VARCHAR(30),
    fasilitas VARCHAR(150),
    tanggal_daftar DATE,
    jam_sesi TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);