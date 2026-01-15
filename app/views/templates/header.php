<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3 vh-100 overflow-y-auto sticky-top" style="width: 250px;">
        <h4 class="mb-4">SMART SCHOOL</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="<?= BASEURL; ?>/dashboard" class="nav-link text-white">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="#dataMasterSubmenu" data-bs-toggle="collapse" class="nav-link text-white dropdown-toggle">
                    <i class="bi bi-database me-2"></i> Data Master
                </a>
                <div class="collapse" id="dataMasterSubmenu">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ms-4">
                        <li><a href="<?= BASEURL; ?>/siswa" class="link-light text-decoration-none rounded p-1">Manajemen Siswa</a></li>
                        <li><a href="<?= BASEURL; ?>/kelas" class="link-light text-decoration-none rounded p-1">Manajemen Kelas</a></li>
                        <li><a href="<?= BASEURL; ?>/mapel" class="link-light text-decoration-none rounded p-1">Manajemen Mapel</a></li>
                        <li><a href="<?= BASEURL; ?>/guru" class="link-light text-decoration-none rounded p-1">Manajemen Guru</a></li>
                        <li><a href="<?= BASEURL; ?>/absensi" class="link-light text-decoration-none rounded p-1">Absensi</a></li>
                        <li><a href="<?= BASEURL; ?>/jadwal" class="link-light text-decoration-none rounded p-1">Jadwal Pelajaran</a></li>
                        <li><a href="<?= BASEURL; ?>/jam" class="link-light text-decoration-none rounded p-1">Jam Pelajaran</a></li>
                        <?php if($_SESSION['role'] == 'admin') : ?>
                            <li><a href="<?= BASEURL; ?>/akun" class="link-light text-decoration-none rounded p-1">Daftar Akun</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </li>
            
            <hr class="text-white">
            <li class="nav-item mb-2">
                <a href="#transaksiSubmenu" data-bs-toggle="collapse" class="nav-link text-white dropdown-toggle">
                    <i class="bi bi-cart-check me-2"></i> Menu Transaksi
                </a>
                <div class="collapse" id="transaksiSubmenu">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ms-4">
                        <li><a href="<?= BASEURL; ?>/kategoripoin" class="link-light text-decoration-none rounded p-1">Kategori Poin</a></li>
                        <li><a href="<?= BASEURL; ?>/riwayatpoin" class="link-light text-decoration-none rounded p-1">Riwayat Poin</a></li>
                    </ul>
                </div>
            </li>

            <hr class="text-white">
            <li class="nav-item mb-2">
                <a href="#laporanSubmenu" data-bs-toggle="collapse" class="nav-link text-white dropdown-toggle">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan
                </a>
                <div class="collapse" id="laporanSubmenu">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ms-4">
                        <li><a href="<?= BASEURL; ?>/laporan/siswa" class="link-light text-decoration-none rounded p-1">Data Siswa</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/guru" class="link-light text-decoration-none rounded p-1">Data Guru</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/kelas" class="link-light text-decoration-none rounded p-1">Data Kelas</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/jadwal" class="link-light text-decoration-none rounded p-1">Jadwal Pelajaran</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/mapel" class="link-light text-decoration-none rounded p-1">Data Mapel</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/absensi" class="link-light text-decoration-none rounded p-1">Absensi</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/poin" class="link-light text-decoration-none rounded p-1">Poin Pelanggaran</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/prestasi" class="link-light text-decoration-none rounded p-1">Poin Prestasi</a></li>
                        <li><a href="<?= BASEURL; ?>/laporan/rekap_poin" class="link-light text-decoration-none rounded p-1">Rekap Total Poin</a></li>
                    </ul>
                </div>
            </li>
        </ul>
        <hr>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <strong><?= $_SESSION['nama_lengkap'] ?? 'User'; ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="<?= BASEURL; ?>/login/logout">Sign out</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
