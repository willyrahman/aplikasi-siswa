<?php

class Jadwal_model {
    private $table = 'jadwal';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllJadwal() {
        $query = "SELECT jadwal.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, guru.nama_guru, jam_pelajaran.nama_sesi, jam_pelajaran.jam_mulai as jam_mulai_sesi, jam_pelajaran.jam_selesai as jam_selesai_sesi
                  FROM " . $this->table . " 
                  JOIN kelas ON jadwal.id_kelas = kelas.id
                  JOIN mata_pelajaran ON jadwal.id_mapel = mata_pelajaran.id
                  JOIN guru ON jadwal.id_guru = guru.id
                  LEFT JOIN jam_pelajaran ON jadwal.id_jam = jam_pelajaran.id
                  ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jam_pelajaran.jam_mulai, jadwal.jam_mulai";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getJadwalById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function cariDataJadwal() {
        $id_kelas = $_POST['id_kelas'];
        $query = "SELECT jadwal.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, guru.nama_guru, jam_pelajaran.nama_sesi, jam_pelajaran.jam_mulai as jam_mulai_sesi, jam_pelajaran.jam_selesai as jam_selesai_sesi
                  FROM " . $this->table . " 
                  JOIN kelas ON jadwal.id_kelas = kelas.id
                  JOIN mata_pelajaran ON jadwal.id_mapel = mata_pelajaran.id
                  JOIN guru ON jadwal.id_guru = guru.id
                  LEFT JOIN jam_pelajaran ON jadwal.id_jam = jam_pelajaran.id
                  WHERE jadwal.id_kelas = ?
                  ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jam_pelajaran.jam_mulai, jadwal.jam_mulai";
        
        $this->db->query($query);
        $this->db->bind('i', $id_kelas);
        return $this->db->resultSet();
    }

    public function tambahDataJadwal($data) {
        $query = "INSERT INTO " . $this->table . " (hari, id_jam, id_kelas, id_mapel, id_guru, ruangan) VALUES (?, ?, ?, ?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('siiiis', $data['hari'], $data['id_jam'], $data['id_kelas'], $data['id_mapel'], $data['id_guru'], $data['ruangan']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }


    public function hapusDataJadwal($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataJadwal($data) {
        $query = "UPDATE " . $this->table . " SET hari = ?, id_jam = ?, id_kelas = ?, id_mapel = ?, id_guru = ?, ruangan = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('siiiisi', $data['hari'], $data['id_jam'], $data['id_kelas'], $data['id_mapel'], $data['id_guru'], $data['ruangan'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }
}
