<?php

class Mapel extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Daftar Mata Pelajaran';
        $data['mapel'] = $this->model('Mapel_model')->getAllMapel();
        
        $this->view('templates/header', $data);
        $this->view('mapel/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Mapel_model')->tambahDataMapel($_POST) > 0 ) {
            header('Location: ' . BASEURL . '/mapel');
            exit;
        } else {
            header('Location: ' . BASEURL . '/mapel');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Mapel_model')->hapusDataMapel($id) > 0 ) {
            header('Location: ' . BASEURL . '/mapel');
            exit;
        } else {
            header('Location: ' . BASEURL . '/mapel');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Mapel_model')->getMapelById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Mapel_model')->ubahDataMapel($_POST) > 0 ) {
            header('Location: ' . BASEURL . '/mapel');
            exit;
        } else {
            header('Location: ' . BASEURL . '/mapel');
            exit;
        }
    }
}
