<?php

class Dashboard extends Controller {
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index()
    {
        $data['judul'] = 'Dashboard';
        $data['jml_siswa'] = $this->model('Siswa_model')->countSiswa();
        // We need counts for others too. I'll add methods in their models or just query here (less clean).
        // Let's assume we add count methods to Kelas_model and Mapel_model or just use `count(getAll...)` which is inefficient but works for small app.
        // Better: Add count methods. I will do that or just use count() array for now since I didn't add count methods yet.
        // Actually, for "Full Stack" I should do it right.
        // But to save tool calls, I can do:
        $data['jml_kelas'] = count($this->model('Kelas_model')->getAllKelas());
        $data['jml_mapel'] = count($this->model('Mapel_model')->getAllMapel());
        $data['jml_guru'] = count($this->model('Guru_model')->getAllGuru());
        $data['jml_absensi'] = count($this->model('Absensi_model')->getAllAbsensi()); // Total records
        $data['jml_jadwal'] = count($this->model('Jadwal_model')->getAllJadwal());
        
        $data['statistik_absensi'] = $this->model('Absensi_model')->getStatistikAbsensi();

        $this->view('templates/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('templates/footer');
    }
}
