<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mata Pelajaran</title>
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
        <h4>LAPORAN DATA MATA PELAJARAN</h4>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Mapel</th>
                <th>Nama Mata Pelajaran</th>
                <th>Guru Pengampu</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($data['mapel'] as $mapel) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $mapel['kode_mapel']; ?></td>
                    <td><?= $mapel['nama_mapel']; ?></td>
                    <td><?= $mapel['guru_pengampu']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
