<?php
// Load config
require_once '../app/config/config.php';

// Connect using MySQLi
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// SQL to run
$sql = "
-- Drop tables in correct order (child first)
DROP TABLE IF EXISTS riwayat_poin;
DROP TABLE IF EXISTS kategori_poin;
DROP TABLE IF EXISTS absensi;
DROP TABLE IF EXISTS jam_pelajaran;
DROP TABLE IF EXISTS jadwal;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS siswa;
DROP TABLE IF EXISTS mata_pelajaran;
DROP TABLE IF EXISTS guru;
DROP TABLE IF EXISTS kelas;

CREATE TABLE kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    wali_kelas VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE guru (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) NOT NULL UNIQUE,
    nama_guru VARCHAR(100) NOT NULL,
    mapel_ampu VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE mata_pelajaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_mapel VARCHAR(100) NOT NULL,
    kode_mapel VARCHAR(20) NOT NULL,
    guru_pengampu VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama_siswa VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    alamat TEXT,
    id_kelas INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id) ON DELETE SET NULL
);

CREATE TABLE absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    tanggal DATE NOT NULL,
    keterangan ENUM('Hadir', 'Izin', 'Sakit', 'Alpha') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id) ON DELETE CASCADE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas') NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    id_kelas INT,
    id_mapel INT,
    id_guru INT,
    ruangan VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (id_mapel) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (id_guru) REFERENCES guru(id) ON DELETE CASCADE
);

CREATE TABLE jam_pelajaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sesi VARCHAR(50) NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE kategori_poin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_poin VARCHAR(100) NOT NULL,
    jenis ENUM('Prestasi', 'Pelanggaran') NOT NULL,
    skor INT NOT NULL,
    sanksi VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE riwayat_poin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    id_kategori_poin INT,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kategori_poin) REFERENCES kategori_poin(id) ON DELETE CASCADE
);

INSERT INTO users (username, password, role, nama_lengkap) VALUES 
('admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'admin', 'Administrator'),
('petugas', '670489f94b6997a870b148f74744ee5676304925', 'petugas', 'Petugas Sekolah');


INSERT INTO kelas (nama_kelas, wali_kelas) VALUES  
('X IPA 1', 'Budi Santoso'),
('X IPA 2', 'Siti Aminah');

INSERT INTO guru (nip, nama_guru, mapel_ampu) VALUES 
('198001', 'Bapak Budi', 'Fisika'),
('198002', 'Ibu Siska', 'Biologi');

INSERT INTO mata_pelajaran (nama_mapel, kode_mapel, guru_pengampu) VALUES 
('Matematika', 'MAT01', 'Dra. Yuni'),
('Bahasa Indonesia', 'IND01', 'Pak Joko');

INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, alamat, id_kelas) VALUES 
('1001', 'Andi Pratama', 'L', 'Jl. Merdeka No. 1', 1),
('1002', 'Dewi Lestari', 'P', 'Jl. Sudirman No. 5', 1),
('1003', 'Citra Kirana', 'P', 'Jl. Anggrek No. 12', 1),
('1004', 'Dimas Anggara', 'L', 'Jl. Melati No. 8', 2),
('1005', 'Elara Putri', 'P', 'Jl. Mawar No. 3', 2),
('1006', 'Fajar Nugraha', 'L', 'Jl. Kenanga No. 20', 1),
('1007', 'Gilang Ramadhan', 'L', 'Jl. Kamboja No. 15', 1),
('1008', 'Hana Pertiwi', 'P', 'Jl. Dahlia No. 4', 2),
('1009', 'Indra Lesmana', 'L', 'Jl. Tulip No. 9', 2),
('1010', 'Joko Susiro', 'L', 'Jl. Flamboyan No. 11', 1);
INSERT INTO jam_pelajaran (nama_sesi, jam_mulai, jam_selesai) VALUES
('Jam Ke-1', '07:00:00', '07:45:00'),
('Jam Ke-2', '07:45:00', '08:30:00'),
('Istirahat', '08:30:00', '08:45:00');

INSERT INTO absensi (id_siswa, tanggal, keterangan) VALUES 
(1, CURDATE(), 'Hadir'),
(2, CURDATE(), 'Sakit'),
(1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir'),
(2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir'),
(1, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Izin');

INSERT INTO kategori_poin (nama_poin, jenis, skor, sanksi) VALUES
('Terlambat Datang', 'Pelanggaran', 5, 'Teguran Lisan'),
('Tidak Mengerjakan PR', 'Pelanggaran', 10, 'Teguran & Tugas Tambahan'),
('Membolos', 'Pelanggaran', 20, 'Panggilan Orang Tua'),
('Juara Lomba Akademik', 'Prestasi', 50, '-'),
('Aktif Organisasi', 'Prestasi', 20, '-');

INSERT INTO riwayat_poin (id_siswa, id_kategori_poin, tanggal, keterangan) VALUES
(1, 1, CURDATE(), 'Terlambat 15 menit'),
(2, 4, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Juara 1 Olimpiade Matematika tingkat Kota');

INSERT INTO jadwal (hari, jam_mulai, jam_selesai, id_kelas, id_mapel, id_guru, ruangan) VALUES
('Senin', '07:00:00', '08:30:00', 1, 1, 1, 'Ruang 101'),
('Senin', '08:45:00', '10:15:00', 1, 2, 2, 'Ruang 101'),
('Selasa', '07:00:00', '08:30:00', 2, 2, 2, 'Ruang 102'),
('Selasa', '08:45:00', '10:15:00', 2, 1, 1, 'Ruang 102');
";

// Execute multi query
if ($mysqli->multi_query($sql)) {
    echo "<h1>Database Updated Successfully!</h1>";
    echo "<p>Dummy data for Absensi, Poin, and general tables has been inserted.</p>";
    echo "<p><a href='" . BASEURL . "/dashboard'>Go back to Dashboard</a></p>";
} else {
    echo "Error: " . $mysqli->error;
}

$mysqli->close();
