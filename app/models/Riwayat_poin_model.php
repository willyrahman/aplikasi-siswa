<?php

class Riwayat_poin_model {
    private $table = 'riwayat_poin';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllRiwayatPoin() {
        $query = "SELECT riwayat_poin.*, siswa.nama_siswa, siswa.nis, kelas.nama_kelas, kategori_poin.nama_poin, kategori_poin.jenis, kategori_poin.skor 
                  FROM " . $this->table . " 
                  JOIN siswa ON riwayat_poin.id_siswa = siswa.id
                  JOIN kelas ON siswa.id_kelas = kelas.id
                  JOIN kategori_poin ON riwayat_poin.id_kategori_poin = kategori_poin.id
                  ORDER BY riwayat_poin.tanggal DESC, riwayat_poin.created_at DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getRiwayatPoinById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = ?');
        $this->db->bind('i', $id);
        return $this->db->single();
    }

    public function cariDataRiwayatPoin() {
        $keyword = $_POST['keyword'];
        $query = "SELECT riwayat_poin.*, siswa.nama_siswa, siswa.nis, kelas.nama_kelas, kategori_poin.nama_poin, kategori_poin.jenis, kategori_poin.skor 
                  FROM " . $this->table . " 
                  JOIN siswa ON riwayat_poin.id_siswa = siswa.id
                  JOIN kelas ON siswa.id_kelas = kelas.id
                  JOIN kategori_poin ON riwayat_poin.id_kategori_poin = kategori_poin.id
                  WHERE siswa.nama_siswa LIKE ? OR siswa.nis LIKE ?
                  ORDER BY riwayat_poin.tanggal DESC";
        
        $this->db->query($query);
        $keyword = "%$keyword%";
        $this->db->bind('ss', $keyword, $keyword);
        return $this->db->resultSet();
    }

    public function getLaporanPoin($id_kelas, $jenis = null) {
        $query = "SELECT riwayat_poin.*, siswa.nama_siswa, kelas.nama_kelas, kategori_poin.nama_poin, kategori_poin.jenis, kategori_poin.skor 
                  FROM " . $this->table . " 
                  JOIN siswa ON riwayat_poin.id_siswa = siswa.id
                  JOIN kelas ON siswa.id_kelas = kelas.id
                  JOIN kategori_poin ON riwayat_poin.id_kategori_poin = kategori_poin.id
                  WHERE siswa.id_kelas = ?";
        
        if($jenis) {
            $query .= " AND kategori_poin.jenis = ?";
        }
        
        $query .= " ORDER BY riwayat_poin.tanggal DESC";
        
        $this->db->query($query);
        
        if($jenis) {
            $this->db->bind('is', $id_kelas, $jenis);
        } else {
            $this->db->bind('i', $id_kelas);
        }
        
        return $this->db->resultSet();
    }

    public function tambahDataRiwayatPoin($data) {
        $query = "INSERT INTO " . $this->table . " (id_siswa, id_kategori_poin, tanggal, keterangan) VALUES (?, ?, ?, ?)";
        $this->db->query($query);
        $this->db->bind('iiss', $data['id_siswa'], $data['id_kategori_poin'], $data['tanggal'], $data['keterangan']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function hapusDataRiwayatPoin($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('i', $id);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }

    public function ubahDataRiwayatPoin($data) {
        $query = "UPDATE " . $this->table . " SET id_siswa = ?, id_kategori_poin = ?, tanggal = ?, keterangan = ? WHERE id = ?";
        $this->db->query($query);
        $this->db->bind('iissi', $data['id_siswa'], $data['id_kategori_poin'], $data['tanggal'], $data['keterangan'], $data['id']);
        
        if($this->db->execute()) {
             return $this->db->rowCount();
        } else {
             return 0;
        }
    }
    public function getRekapPoinByKelas($id_kelas) {
        $query = "SELECT siswa.id, siswa.nis, siswa.nama_siswa, kelas.nama_kelas,
                         SUM(CASE WHEN kategori_poin.jenis = 'Pelanggaran' THEN kategori_poin.skor ELSE 0 END) as total_pelanggaran,
                         SUM(CASE WHEN kategori_poin.jenis = 'Prestasi' THEN kategori_poin.skor ELSE 0 END) as total_prestasi
                  FROM siswa
                  JOIN kelas ON siswa.id_kelas = kelas.id
                  LEFT JOIN riwayat_poin ON siswa.id = riwayat_poin.id_siswa
                  LEFT JOIN kategori_poin ON riwayat_poin.id_kategori_poin = kategori_poin.id
                  WHERE siswa.id_kelas = ?
                  GROUP BY siswa.id
                  ORDER BY siswa.nama_siswa ASC";
        
        $this->db->query($query);
        $this->db->bind('i', $id_kelas);
        return $this->db->resultSet();
    }
}
