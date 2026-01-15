<?php

class Siswa extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Daftar Siswa';
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswa();
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas(); // For the dropdown in modal
        
        $this->view('templates/header', $data);
        $this->view('siswa/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        $foto = $this->model('Siswa_model')->uploadFoto();
        $_POST['foto'] = $foto;

        if( $this->model('Siswa_model')->tambahDataSiswa($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        } else {
             Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        }
    }

    public function hapus($id) {
        if( $this->model('Siswa_model')->hapusDataSiswa($id) > 0 ) {
             Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        } else {
             Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        }
    }

    public function getubah() {
        echo json_encode($this->model('Siswa_model')->getSiswaById($_POST['id']));
    }

    public function ubah() {
        // Cek jika ada file yang diupload
        if($_FILES['foto']['error'] === 4) {
             // Tidak ada gambar yang diupload, gunakan gambar lama (should be handled in Model if not passed)
             // But simpler: just prepare $_POST['foto'] = '' or don't set it. 
             // Logic in model checks for 'foto'.
             // Wait, logic in model: if (isset($data['foto']) && !empty($data['foto']))
             // So if error===4, we want to skip updating photo.
             // But wait, what if we want to KEEP the old photo? The model doesn't fetch old photo. 
             // The model Update method only updates if foto is set.
        } else {
             $foto = $this->model('Siswa_model')->uploadFoto();
             if ($foto) {
                 $_POST['foto'] = $foto;
             }
        }

        if( $this->model('Siswa_model')->ubahDataSiswa($_POST) > 0 ) {
             Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        }
    }
}
