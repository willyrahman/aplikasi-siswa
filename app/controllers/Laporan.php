<?php

class Laporan extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Pusat Laporan';
        $this->view('templates/header', $data);
        $this->view('laporan/index', $data);
        $this->view('templates/footer');
    }

    public function absensi() {
        $data['judul'] = 'Laporan Absensi';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();
        
        $data['absensi'] = [];
        $data['filter'] = [];

        // Logic filter atau cetak sama-sama butuh data
        if(isset($_POST['filter']) || isset($_POST['cetak'])) {
            $id_kelas = $_POST['id_kelas'];
            $bulan = $_POST['bulan'];
            $tahun = $_POST['tahun'];
            $data['absensi'] = $this->model('Absensi_model')->getLaporanAbsensi($id_kelas, $bulan, $tahun);
            $data['filter'] = ['id_kelas' => $id_kelas, 'bulan' => $bulan, 'tahun' => $tahun];
        }

        if(isset($_POST['cetak'])) {
            $this->view('laporan/cetak_absensi', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/absensi', $data);
            $this->view('templates/footer');
        }
    }

    public function poin() {
        $data['judul'] = 'Laporan Poin Siswa';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();

        $data['poin'] = [];
        $data['filter'] = [];

        if(isset($_POST['filter']) || isset($_POST['cetak'])) {
            $id_kelas = $_POST['id_kelas'];
            $data['poin'] = $this->model('Riwayat_poin_model')->getLaporanPoin($id_kelas);
            $data['filter'] = ['id_kelas' => $id_kelas];
        }

        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_poin', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/poin', $data);
            $this->view('templates/footer');
        }
    }
    public function siswa() {
        $data['judul'] = 'Laporan Data Siswa';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();
        
        $data['siswa'] = [];
        $data['filter'] = [];

        if(isset($_POST['filter']) || isset($_POST['cetak'])) {
            $id_kelas = $_POST['id_kelas'];
            $data['siswa'] = $this->model('Siswa_model')->getSiswaByKelas($id_kelas); // Need to implement this in Siswa_model
            $data['filter'] = ['id_kelas' => $id_kelas];
        }

        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_siswa', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/siswa', $data);
            $this->view('templates/footer');
        }
    }

    public function guru() {
        $data['judul'] = 'Laporan Data Guru';
        $data['guru'] = $this->model('Guru_model')->getAllGuru();
        
        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_guru', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/guru', $data);
            $this->view('templates/footer');
        }
    }

    public function kelas() {
        $data['judul'] = 'Laporan Data Kelas';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();
        
        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_kelas', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/kelas', $data);
            $this->view('templates/footer');
        }
    }

    public function jadwal() {
        $data['judul'] = 'Laporan Jadwal Pelajaran';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();
        
        $data['jadwal'] = [];
        $data['filter'] = [];

        if(isset($_POST['filter']) || isset($_POST['cetak'])) {
            $id_kelas = $_POST['id_kelas'];
            $this->model('Jadwal_model')->cariDataJadwal(); // Uses $_POST inside model, might need adjustment or manual passing
            // Wait, cariDataJadwal in Jadwal_model uses $_POST['id_kelas']. 
            // Better to make a getJadwalByKelas method or manually set $_POST if we want to reuse.
            // But strict MVC would prefer passing args. 
            // Let's modify Jadwal_model to accept args or just rely on POST for now since we posted here.
            $data['jadwal'] = $this->model('Jadwal_model')->cariDataJadwal(); 
            $data['filter'] = ['id_kelas' => $id_kelas];
        }

        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_jadwal', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/jadwal', $data);
            $this->view('templates/footer');
        }
    }

    public function prestasi() {
        $data['judul'] = 'Laporan Poin Prestasi';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();

        $data['poin'] = [];
        $data['filter'] = [];

        if(isset($_POST['filter']) || isset($_POST['cetak'])) {
            $id_kelas = $_POST['id_kelas'];
            $data['poin'] = $this->model('Riwayat_poin_model')->getLaporanPoin($id_kelas, 'Prestasi'); // Modify model to accept jenis
            $data['filter'] = ['id_kelas' => $id_kelas];
        }

        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_prestasi', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/prestasi', $data);
            $this->view('templates/footer');
        }
    }
    public function mapel() {
        $data['judul'] = 'Laporan Data Mata Pelajaran';
        $data['mapel'] = $this->model('Mapel_model')->getAllMapel();
        
        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_mapel', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/mapel', $data);
            $this->view('templates/footer');
        }
    }

    public function rekap_poin() {
        $data['judul'] = 'Laporan Rekap Total Poin';
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();

        $data['rekap'] = [];
        $data['filter'] = [];

        if(isset($_POST['filter']) || isset($_POST['cetak'])) {
            $id_kelas = $_POST['id_kelas'];
            $data['rekap'] = $this->model('Riwayat_poin_model')->getRekapPoinByKelas($id_kelas); 
            $data['filter'] = ['id_kelas' => $id_kelas];
        }

        if(isset($_POST['cetak'])) {
             $this->view('laporan/cetak_rekap_poin', $data);
        } else {
            $this->view('templates/header', $data);
            $this->view('laporan/rekap_poin', $data);
            $this->view('templates/footer');
        }
    }
}
