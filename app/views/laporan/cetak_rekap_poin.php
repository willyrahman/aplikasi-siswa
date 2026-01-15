<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Total Poin</title>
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
        <h4>LAPORAN REKAP TOTAL POIN</h4>
        <?php if(!empty($data['rekap'])): ?>
            <p>Kelas: <?= $data['rekap'][0]['nama_kelas']; ?></p>
        <?php endif; ?>
    </div>

    <table class="table">
         <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Total Poin Pelanggaran</th>
                <th>Total Poin Prestasi</th>
                <th>Total Poin Akhir</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($data['rekap'] as $r) : ?>
                <?php $akhir = $r['total_prestasi'] - $r['total_pelanggaran']; ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $r['nis']; ?></td>
                    <td><?= $r['nama_siswa']; ?></td>
                    <td><?= $r['total_pelanggaran']; ?></td>
                    <td><?= $r['total_prestasi']; ?></td>
                    <td><?= $akhir; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
