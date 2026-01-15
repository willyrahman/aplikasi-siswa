<?php

class Jadwal extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Jadwal Pelajaran';
        $data['jadwal'] = $this->model('Jadwal_model')->getAllJadwal();
        
        // Load data for dropdowns
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();
        $data['mapel'] = $this->model('Mapel_model')->getAllMapel();
        $data['guru'] = $this->model('Guru_model')->getAllGuru();
        $data['jam'] = $this->model('Jam_model')->getAllJam();
        
        $this->view('templates/header', $data);
        $this->view('jadwal/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['judul'] = 'Jadwal Pelajaran';
        $data['jadwal'] = $this->model('Jadwal_model')->cariDataJadwal();
        
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();
        $data['mapel'] = $this->model('Mapel_model')->getAllMapel();
        $data['guru'] = $this->model('Guru_model')->getAllGuru();
        $data['jam'] = $this->model('Jam_model')->getAllJam();
        
        $this->view('templates/header', $data);
        $this->view('jadwal/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Jadwal_model')->tambahDataJadwal($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Jadwal_model')->hapusDataJadwal($id) > 0 ) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Jadwal_model')->getJadwalById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Jadwal_model')->ubahDataJadwal($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        }
    }
}
