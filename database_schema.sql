-- Database Schema for School Management System

CREATE DATABASE IF NOT EXISTS db_sekolah;
USE db_sekolah;

-- Table: Kelas (Classes)
CREATE TABLE IF NOT EXISTS kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    wali_kelas VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: Mata Pelajaran (Subjects)
CREATE TABLE IF NOT EXISTS mata_pelajaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_mapel VARCHAR(100) NOT NULL,
    kode_mapel VARCHAR(20) NOT NULL,
    guru_pengampu VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: Siswa (Students)
CREATE TABLE IF NOT EXISTS siswa (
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

-- Dummy Data for testing
INSERT INTO kelas (nama_kelas, wali_kelas) VALUES 
('X IPA 1', 'Budi Santoso'),
('X IPA 2', 'Siti Aminah');

INSERT INTO mata_pelajaran (nama_mapel, kode_mapel, guru_pengampu) VALUES 
('Matematika', 'MAT01', 'Dra. Yuni'),
('Bahasa Indonesia', 'IND01', 'Pak Joko');

INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, alamat, id_kelas) VALUES 
('1001', 'Andi Pratama', 'L', 'Jl. Merdeka No. 1', 1),
('1002', 'Dewi Lestari', 'P', 'Jl. Sudirman No. 5', 1);
