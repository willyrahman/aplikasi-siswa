<?php

class Guru extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Daftar Guru';
        $data['guru'] = $this->model('Guru_model')->getAllGuru();
        
        $this->view('templates/header', $data);
        $this->view('guru/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Guru_model')->tambahDataGuru($_POST) > 0 ) {
            header('Location: ' . BASEURL . '/guru');
            exit;
        } else {
            header('Location: ' . BASEURL . '/guru');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Guru_model')->hapusDataGuru($id) > 0 ) {
            header('Location: ' . BASEURL . '/guru');
            exit;
        } else {
            header('Location: ' . BASEURL . '/guru');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Guru_model')->getGuruById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Guru_model')->ubahDataGuru($_POST) > 0 ) {
            header('Location: ' . BASEURL . '/guru');
            exit;
        } else {
            header('Location: ' . BASEURL . '/guru');
            exit;
        }
    }
}
