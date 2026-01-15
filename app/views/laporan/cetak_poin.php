<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Poin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: sans-serif; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <style>
        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }
            body {
                font-family: 'Times New Roman', Times, serif;
                font-size: 12pt;
                color: #000;
            }
            .no-print { display: none; }
            h3 { font-size: 16pt; margin-bottom: 5px; }
            p { font-size: 12pt; margin-bottom: 20px; }
            .table th { background-color: #f0f0f0 !important; color: #000 !important; font-weight: bold; border: 1px solid #000 !important; }
            .table td { border: 1px solid #000 !important; padding: 5px; }
            a { text-decoration: none; color: #000; }
        }
    </style>
    <div class="container mt-4">
        <h3 class="text-center">Laporan Poin Siswa</h3>
        <hr>
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Skor</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($data['poin'])) : ?>
                    <tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>
                <?php else : ?>
                    <?php $no=1; foreach($data['poin'] as $row) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['tanggal']; ?></td>
                        <td><?= $row['nama_siswa']; ?></td>
                        <td><?= $row['nama_poin']; ?></td>
                        <td><?= $row['jenis']; ?></td>
                        <td><?= $row['skor']; ?></td>
                        <td><?= $row['keterangan']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
