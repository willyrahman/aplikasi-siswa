<?php

class Absensi_model {
    private $table = 'absensi';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllAbsensi() {
        $query = "SELECT absensi.*, siswa.nama_siswa, siswa.nis, kelas.nama_kelas 
                  FROM " . $this->table . " 
                  JOIN siswa ON absensi.id_siswa = siswa.id
                  JOIN kelas ON siswa.id_kelas = kelas.id
                  ORDER BY absensi.tanggal DESC, absensi.created_at DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getAbsensiById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function cariDataAbsensi() {
        $keyword = $_POST['keyword'];
        $query = "SELECT absensi.*, siswa.nama_siswa, siswa.nis, kelas.nama_kelas 
                  FROM " . $this->table . " 
                  JOIN siswa ON absensi.id_siswa = siswa.id
                  JOIN kelas ON siswa.id_kelas = kelas.id
                  WHERE siswa.nama_siswa LIKE ? OR siswa.nis LIKE ?";
        
        $this->db->query($query);
        $keyword = "%$keyword%";
        $this->db->bind('ss', $keyword, $keyword);
        return $this->db->resultSet();
    }

    public function getStatistikAbsensi() {
        $query = "SELECT keterangan, COUNT(*) as jumlah FROM " . $this->table . " GROUP BY keterangan";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getLaporanAbsensi($id_kelas, $bulan, $tahun) {
        $query = "SELECT absensi.*, siswa.nama_siswa, kelas.nama_kelas 
                  FROM " . $this->table . " 
                  JOIN siswa ON absensi.id_siswa = siswa.id
                  JOIN kelas ON siswa.id_kelas = kelas.id
                  WHERE siswa.id_kelas = ? AND MONTH(absensi.tanggal) = ? AND YEAR(absensi.tanggal) = ?
                  ORDER BY absensi.tanggal ASC, siswa.nama_siswa ASC";
        $this->db->query($query);
        $this->db->bind('iii', $id_kelas, $bulan, $tahun);
        return $this->db->resultSet();
    }

    public function tambahDataAbsensi($data) {
        $query = "INSERT INTO " . $this->table . " (id_siswa, tanggal, keterangan) VALUES (?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('iss', $data['id_siswa'], $data['tanggal'], $data['keterangan']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }


    public function hapusDataAbsensi($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataAbsensi($data) {
        $query = "UPDATE " . $this->table . " SET id_siswa = ?, tanggal = ?, keterangan = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('issi', $data['id_siswa'], $data['tanggal'], $data['keterangan'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }
}
