<?php

class Jam extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Pengaturan Jam Pelajaran';
        $data['jam'] = $this->model('Jam_model')->getAllJam();
        
        $this->view('templates/header', $data);
        $this->view('jam/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['judul'] = 'Pengaturan Jam Pelajaran';
        $data['jam'] = $this->model('Jam_model')->cariDataJam();
        
        $this->view('templates/header', $data);
        $this->view('jam/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Jam_model')->tambahDataJam($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/jam');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/jam');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Jam_model')->hapusDataJam($id) > 0 ) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/jam');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/jam');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Jam_model')->getJamById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Jam_model')->ubahDataJam($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/jam');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/jam');
            exit;
        }
    }
}
