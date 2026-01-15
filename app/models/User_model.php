<?php

class User_model {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getUserByUsername($username) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE username = ?');
        $this->db->bind('s', $username);
        return $this->db->single();
    }

    public function getAllUsers() {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getUserById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = ?');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function tambahDataUser($data) {
        $query = "INSERT INTO " . $this->table . " (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)";
        $this->db->query($query);
        // We will store plain text password for now as per existing Login controller logic (step 407 observation)
        // OR we can switch to standard password_hash. The Login controller (step 407) DOES check password_verify first.
        // So it is safe to use password_hash here.
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->db->bind('ssss', $data['username'], $password, $data['nama_lengkap'], $data['role']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function hapusDataUser($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataUser($data) {
        if(!empty($data['password'])) {
            $query = "UPDATE " . $this->table . " SET username = ?, password = ?, nama_lengkap = ?, role = ? WHERE id = ?";
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $this->db->query($query);
            $this->db->bind('ssssi', $data['username'], $password, $data['nama_lengkap'], $data['role'], $data['id']);
        } else {
            $query = "UPDATE " . $this->table . " SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?";
            $this->db->query($query);
            $this->db->bind('sssi', $data['username'], $data['nama_lengkap'], $data['role'], $data['id']);
        }
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function cariDataUser() {
        $keyword = $_POST['keyword'];
        $query = "SELECT * FROM " . $this->table . " WHERE nama_lengkap LIKE ? OR username LIKE ?";
        $this->db->query($query);
        $keyword = "%$keyword%";
        $this->db->bind('ss', $keyword, $keyword);
        return $this->db->resultSet();
    }
}
