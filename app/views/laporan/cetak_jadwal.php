<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal Pelajaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h3>SMART SCHOOL</h3>
        <h4>LAPORAN JADWAL PELAJARAN</h4>
    </div>

    <?php if(!empty($data['jadwal'])): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Hari</th>
                <th>Jam</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Ruangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['jadwal'] as $jadwal) : ?>
                <tr>
                    <td><?= $jadwal['hari']; ?></td>
                    <td>
                        <?php 
                            if(isset($jadwal['nama_sesi'])) {
                                echo $jadwal['nama_sesi'] . " (" . $jadwal['jam_mulai_sesi'] . " - " . $jadwal['jam_selesai_sesi'] . ")";
                            } else {
                                echo $jadwal['jam_mulai'] . " - " . $jadwal['jam_selesai'];
                            }
                        ?>
                    </td>
                    <td><?= $jadwal['nama_mapel']; ?></td>
                    <td><?= $jadwal['nama_guru']; ?></td>
                    <td><?= $jadwal['ruangan']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="text-center">Tidak ada data jadwal tersedia.</p>
    <?php endif; ?>
</body>
</html>
