<?php

class Jam_model {
    private $table = 'jam_pelajaran';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllJam() {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY jam_mulai ASC');
        return $this->db->resultSet();
    }

    public function getJamById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = ?');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function cariDataJam() {
        $keyword = $_POST['keyword'];
        $query = "SELECT * FROM " . $this->table . " WHERE nama_sesi LIKE ? OR jam_mulai LIKE ?";
        $this->db->query($query);
        $keyword = "%$keyword%";
        $this->db->bind('ss', $keyword, $keyword);
        return $this->db->resultSet();
    }

    public function tambahDataJam($data) {
        $query = "INSERT INTO " . $this->table . " (nama_sesi, jam_mulai, jam_selesai) VALUES (?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('sss', $data['nama_sesi'], $data['jam_mulai'], $data['jam_selesai']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function hapusDataJam($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataJam($data) {
        $query = "UPDATE " . $this->table . " SET nama_sesi = ?, jam_mulai = ?, jam_selesai = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('sssi', $data['nama_sesi'], $data['jam_mulai'], $data['jam_selesai'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }
}
