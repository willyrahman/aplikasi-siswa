<?php

class Guru_model {
    private $table = 'guru';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllGuru() {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getGuruById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function tambahDataGuru($data) {
        $query = "INSERT INTO " . $this->table . " (nip, nama_guru, mapel_ampu) VALUES (?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('sss', $data['nip'], $data['nama_guru'], $data['mapel_ampu']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }


    public function hapusDataGuru($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataGuru($data) {
        $query = "UPDATE " . $this->table . " SET nip = ?, nama_guru = ?, mapel_ampu = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('sssi', $data['nip'], $data['nama_guru'], $data['mapel_ampu'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }
}
