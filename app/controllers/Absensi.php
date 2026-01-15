<?php

class Absensi extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Daftar Absensi';
        $data['absensi'] = $this->model('Absensi_model')->getAllAbsensi();
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswa(); // For Dropdown
        
        $this->view('templates/header', $data);
        $this->view('absensi/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['judul'] = 'Daftar Absensi';
        $data['absensi'] = $this->model('Absensi_model')->cariDataAbsensi();
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswa();
        
        $this->view('templates/header', $data);
        $this->view('absensi/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Absensi_model')->tambahDataAbsensi($_POST) > 0 ) {
            header('Location: ' . BASEURL . '/absensi');
            exit;
        } else {
            header('Location: ' . BASEURL . '/absensi');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Absensi_model')->hapusDataAbsensi($id) > 0 ) {
            header('Location: ' . BASEURL . '/absensi');
            exit;
        } else {
            header('Location: ' . BASEURL . '/absensi');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Absensi_model')->getAbsensiById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Absensi_model')->ubahDataAbsensi($_POST) > 0 ) {
            header('Location: ' . BASEURL . '/absensi');
            exit;
        } else {
            header('Location: ' . BASEURL . '/absensi');
            exit;
        }
    }
}
