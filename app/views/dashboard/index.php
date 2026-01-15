<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h2>Dashboard</h2>
            <p class="text-muted">Selamat datang di Aplikasi Manajemen Sekolah</p>
        </div>
    </div>

    <div class="row">
        <!-- Card Siswa -->
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Siswa</div>
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people-fill display-4"></i></h5>
                    <p class="card-text">Total Siswa: <?= $data['jml_siswa']; ?></p>
                </div>
            </div>
        </div>

        <!-- Card Kelas -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Kelas</div>
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-person-workspace display-4"></i></h5>
                    <p class="card-text">Total Kelas: <?= $data['jml_kelas']; ?></p>
                </div>
            </div>
        </div>

        <!-- Card Mapel -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Mata Pelajaran</div>
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-book-fill display-4"></i></h5>
                    <p class="card-text">Total Mapel: <?= $data['jml_mapel']; ?></p>
                </div>
            </div>
        </div>

        <!-- Card Guru -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Guru</div>
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-person-badge display-4"></i></h5>
                    <p class="card-text">Total Guru: <?= $data['jml_guru']; ?></p>
                </div>
            </div>
        </div>

        <!-- Card Absensi -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-header">Absensi</div>
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar-check display-4"></i></h5>
                    <p class="card-text">Total Data: <?= $data['jml_absensi']; ?></p>
                </div>
            </div>
        </div>

        <!-- Card Jadwal -->
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Jadwal</div>
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar3 display-4"></i></h5>
                    <p class="card-text">Total Jadwal: <?= $data['jml_jadwal']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Distribusi Siswa per Kelas</div>
                <div class="card-body">
                    <canvas id="chartSiswa"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Statistik Absensi</div>
                <div class="card-body">
                    <canvas id="chartAbsensi"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Data for Chart Siswa (Dummy distribution for demo if detailed data not passed, or use PHP to inject)
    // For now, let's use the totals we have. To be precise, we need a query group by class.
    
    // Example Static Data for demo effect
    const ctxSiswa = document.getElementById('chartSiswa');
    new Chart(ctxSiswa, {
        type: 'bar',
        data: {
            labels: ['X IPA 1', 'X IPA 2', 'XI IPA 1', 'XI IPA 2'],
            datasets: [{
                label: 'Jumlah Siswa',
                data: [30, 32, 28, 29],
                borderWidth: 1
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });

    const ctxAbsensi = document.getElementById('chartAbsensi');
    
    <?php
        $labels = [];
        $values = [];
        $colors = [];
        
        // Define colors for each status
        $colorMap = [
            'Hadir' => '#28a745', // Green
            'Izin' => '#ffc107',  // Yellow
            'Sakit' => '#17a2b8', // Cyan
            'Alpha' => '#dc3545'  // Red
        ];

        foreach($data['statistik_absensi'] as $stat) {
            $labels[] = $stat['keterangan'];
            $values[] = $stat['jumlah'];
            $colors[] = $colorMap[$stat['keterangan']] ?? '#6c757d'; // Default grey
        }
    ?>

    new Chart(ctxAbsensi, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($labels); ?>,
            datasets: [{
                label: 'Kehadiran',
                data: <?= json_encode($values); ?>,
                backgroundColor: <?= json_encode($colors); ?>,
                hoverOffset: 4
            }]
        }
    });
</script>
