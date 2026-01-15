<?php

class Kategori_poin_model {
    private $table = 'kategori_poin';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllKategoriPoin() {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getKategoriPoinById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = ?');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function cariDataKategoriPoin() {
        $keyword = $_POST['keyword'];
        $query = "SELECT * FROM " . $this->table . " WHERE nama_poin LIKE ?";
        $this->db->query($query);
        $keyword = "%$keyword%";
        $this->db->bind('s', $keyword);
        return $this->db->resultSet();
    }

    public function tambahDataKategoriPoin($data) {
        $query = "INSERT INTO " . $this->table . " (nama_poin, jenis, skor, sanksi) VALUES (?, ?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('ssis', $data['nama_poin'], $data['jenis'], $data['skor'], $data['sanksi']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function hapusDataKategoriPoin($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataKategoriPoin($data) {
        $query = "UPDATE " . $this->table . " SET nama_poin = ?, jenis = ?, skor = ?, sanksi = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('ssisi', $data['nama_poin'], $data['jenis'], $data['skor'], $data['sanksi'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }
}
