<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Poin Prestasi</title>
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
        <h4>LAPORAN PRESTASI SISWA</h4>
        <?php if(!empty($data['poin'])): ?>
            <p>Kelas: <?= $data['poin'][0]['nama_kelas']; ?></p>
        <?php endif; ?>
    </div>

    <?php if(!empty($data['poin'])): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Prestasi</th>
                <th>Poin</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['poin'] as $p) : ?>
                <tr>
                    <td><?= $p['tanggal']; ?></td>
                    <td><?= $p['nama_siswa']; ?></td>
                    <td><?= $p['nama_poin']; ?></td>
                    <td><?= $p['skor']; ?></td>
                    <td><?= $p['keterangan']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="text-center">Tidak ada data prestasi tersedia.</p>
    <?php endif; ?>
</body>
</html>
