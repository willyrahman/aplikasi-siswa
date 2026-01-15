<?php

class Kelas extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Daftar Kelas';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();
        
        $this->view('templates/header', $data);
        $this->view('kelas/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Kelas_model')->tambahDataKelas($_POST) > 0 ) {
            // Flash message could be added here
            header('Location: ' . BASEURL . '/kelas');
            exit;
        } else {
             // Handle error
            header('Location: ' . BASEURL . '/kelas');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Kelas_model')->hapusDataKelas($id) > 0 ) {
            header('Location: ' . BASEURL . '/kelas');
            exit;
        } else {
            header('Location: ' . BASEURL . '/kelas');
            exit;
        }
    }

    public function getubah() {
        // Defines for AJAX if we use modal, or just returns JSON
        echo json_encode($this->model('Kelas_model')->getKelasById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Kelas_model')->ubahDataKelas($_POST) > 0 ) {
            header('Location: ' . BASEURL . '/kelas');
            exit;
        } else {
            header('Location: ' . BASEURL . '/kelas');
            exit;
        }
    }
}
