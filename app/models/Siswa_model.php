<?php

class Siswa_model {
    private $table = 'siswa';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllSiswa() {
        // Init query
        // We want to join with kelas table to show class name instead of ID
        $query = "SELECT siswa.*, kelas.nama_kelas 
                  FROM " . $this->table . " 
                  LEFT JOIN kelas ON siswa.id_kelas = kelas.id
                  ORDER BY siswa.nama_siswa ASC";
        
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getSiswaByKelas($id_kelas) {
        $query = "SELECT siswa.*, kelas.nama_kelas 
                  FROM " . $this->table . " 
                  LEFT JOIN kelas ON siswa.id_kelas = kelas.id
                  WHERE siswa.id_kelas = ?
                  ORDER BY siswa.nama_siswa ASC";
        $this->db->query($query);
        $this->db->bind('i', $id_kelas);
        return $this->db->resultSet();
    }

    public function getSiswaById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function tambahDataSiswa($data) {
        // Upload Foto logic handled in Controller usually, but passing filename here
        $foto = isset($data['foto']) ? $data['foto'] : 'default.jpg';
        
        $query = "INSERT INTO " . $this->table . " (nis, nama_siswa, jenis_kelamin, alamat, id_kelas, foto) VALUES (?, ?, ?, ?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('ssssis', $data['nis'], $data['nama_siswa'], $data['jenis_kelamin'], $data['alamat'], $data['id_kelas'], $foto);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function hapusDataSiswa($id) {
        // Get foto name to delete it
        $this->db->query('SELECT foto FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('i', $id);
        $siswa = $this->db->single();

        if ($siswa['foto'] != 'default.jpg') {
            if (file_exists('img/' . $siswa['foto'])) {
                unlink('img/' . $siswa['foto']);
            }
        }

        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataSiswa($data) {
        if (isset($data['foto']) && !empty($data['foto'])) {
             $query = "UPDATE " . $this->table . " SET nis = ?, nama_siswa = ?, jenis_kelamin = ?, alamat = ?, id_kelas = ?, foto = ? WHERE id = ?";
             $this->db->query($query);
             $this->db->bind('ssssisi', $data['nis'], $data['nama_siswa'], $data['jenis_kelamin'], $data['alamat'], $data['id_kelas'], $data['foto'], $data['id']);
        } else {
             $query = "UPDATE " . $this->table . " SET nis = ?, nama_siswa = ?, jenis_kelamin = ?, alamat = ?, id_kelas = ? WHERE id = ?";
             $this->db->query($query);
             $this->db->bind('ssssii', $data['nis'], $data['nama_siswa'], $data['jenis_kelamin'], $data['alamat'], $data['id_kelas'], $data['id']);
        }

        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function uploadFoto() {
        $namaFile = $_FILES['foto']['name'];
        $ukuranFile = $_FILES['foto']['size'];
        $error = $_FILES['foto']['error'];
        $tmpName = $_FILES['foto']['tmp_name'];

        // Cek apakah tidak ada gambar yang diupload
        if ($error === 4) {
             return 'default.jpg';
        }

        // Cek apakah yang diupload adalah gambar
        $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
        $ekstensiGambar = explode('.', $namaFile);
        $ekstensiGambar = strtolower(end($ekstensiGambar));
        
        if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
            // Flasher::setFlash('gagal', 'upload gambar', 'danger');
            // return false;
            // For now just return default if invalid (or handle error better)
            return false;
        }

        // Cek jika ukurannya terlalu besar (example 2MB)
        if ($ukuranFile > 2000000) {
             return false;
        }

        // Lolos pengecekan, gambar siap diupload
        // generate nama baru
        $namaFileBaru = uniqid();
        $namaFileBaru .= '.';
        $namaFileBaru .= $ekstensiGambar;

        move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

        return $namaFileBaru;
    }
    
    public function countSiswa() {
        $this->db->query('SELECT count(*) as total FROM ' . $this->table);
        $result = $this->db->single();
        return $result['total'];
    }
}
