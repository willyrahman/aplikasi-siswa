<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa</title>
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
        <h4>LAPORAN DATA SISWA</h4>
        <?php if(!empty($data['siswa'])): ?>
            <p>Kelas: <?= $data['siswa'][0]['nama_kelas']; ?></p>
        <?php endif; ?>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($data['siswa'] as $siswa) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $siswa['nis']; ?></td>
                    <td><?= $siswa['nama_siswa']; ?></td>
                    <td><?= $siswa['jenis_kelamin']; ?></td>
                    <td><?= $siswa['alamat']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
