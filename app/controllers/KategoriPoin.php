<?php

class KategoriPoin extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Data Kategori Poin';
        $data['kategori_poin'] = $this->model('Kategori_poin_model')->getAllKategoriPoin();
        
        $this->view('templates/header', $data);
        $this->view('kategori_poin/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['judul'] = 'Data Kategori Poin';
        $data['kategori_poin'] = $this->model('Kategori_poin_model')->cariDataKategoriPoin();
        
        $this->view('templates/header', $data);
        $this->view('kategori_poin/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Kategori_poin_model')->tambahDataKategoriPoin($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/kategoripoin');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/kategoripoin');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Kategori_poin_model')->hapusDataKategoriPoin($id) > 0 ) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/kategoripoin');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/kategoripoin');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Kategori_poin_model')->getKategoriPoinById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Kategori_poin_model')->ubahDataKategoriPoin($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/kategoripoin');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/kategoripoin');
            exit;
        }
    }
}
