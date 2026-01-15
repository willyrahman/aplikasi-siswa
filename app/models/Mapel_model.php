<?php

class Mapel_model {
    private $table = 'mata_pelajaran';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllMapel() {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getMapelById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function tambahDataMapel($data) {
        $query = "INSERT INTO " . $this->table . " (nama_mapel, kode_mapel, guru_pengampu) VALUES (?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('sss', $data['nama_mapel'], $data['kode_mapel'], $data['guru_pengampu']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }


    public function hapusDataMapel($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataMapel($data) {
        $query = "UPDATE " . $this->table . " SET nama_mapel = ?, kode_mapel = ?, guru_pengampu = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('sssi', $data['nama_mapel'], $data['kode_mapel'], $data['guru_pengampu'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }
}
