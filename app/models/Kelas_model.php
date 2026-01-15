<?php

class Kelas_model {
    private $table = 'kelas';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllKelas() {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getKelasById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        // Note: My Database wrapper was MySQLi based binding params (?) or named (:id)?
        // My Database.php wrapper had: $stmt->bind_param($types, ...$params)
        // Wait, I implemented a MySQLi wrapper that expects types.
        // I need to adjust this model to use the wrapper correctly.
        // Let's re-read the wrapper logic I wrote in Step 27.
        // query($query) -> prepare.
        // bind($types, ...params).
        
        // I should use ? for placeholders in MySQLi.
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = ?');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function tambahDataKelas($data) {
        $query = "INSERT INTO " . $this->table . " (nama_kelas, wali_kelas) VALUES (?, ?)";
        $this->db->query($query);
        $this->db->bind('ss', $data['nama_kelas'], $data['wali_kelas']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }


    public function hapusDataKelas($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataKelas($data) {
        $query = "UPDATE " . $this->table . " SET nama_kelas = ?, wali_kelas = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('ssi', $data['nama_kelas'], $data['wali_kelas'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount(); // This might return 0 if no fields changed, but that's fine.
             // Actually execute returns bool. rowCount returns affected.
             // If execute return true, return rowCount.
        } else {
             return 0;
        }
    }
}
