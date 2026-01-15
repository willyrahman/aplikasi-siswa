<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Guru</title>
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
        <h4>LAPORAN DATA GURU</h4>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran Diampu</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($data['guru'] as $guru) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $guru['nip']; ?></td>
                    <td><?= $guru['nama_guru']; ?></td>
                    <td><?= $guru['mapel_ampu']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
