<?php

class RiwayatPoin extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Riwayat Poin Siswa';
        $data['riwayat'] = $this->model('Riwayat_poin_model')->getAllRiwayatPoin();
        
        // Load data for dropdowns
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswa();
        $data['kategori'] = $this->model('Kategori_poin_model')->getAllKategoriPoin();
        
        $this->view('templates/header', $data);
        $this->view('riwayat_poin/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['judul'] = 'Riwayat Poin Siswa';
        $data['riwayat'] = $this->model('Riwayat_poin_model')->cariDataRiwayatPoin();
        
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswa();
        $data['kategori'] = $this->model('Kategori_poin_model')->getAllKategoriPoin();
        
        $this->view('templates/header', $data);
        $this->view('riwayat_poin/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if( $this->model('Riwayat_poin_model')->tambahDataRiwayatPoin($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/riwayatpoin');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/riwayatpoin');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Riwayat_poin_model')->hapusDataRiwayatPoin($id) > 0 ) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/riwayatpoin');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/riwayatpoin');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Riwayat_poin_model')->getRiwayatPoinById($_POST['id']));
    }

    public function ubah() {
        if( $this->model('Riwayat_poin_model')->ubahDataRiwayatPoin($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/riwayatpoin');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/riwayatpoin');
            exit;
        }
    }
}
