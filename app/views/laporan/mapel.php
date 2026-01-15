<div class="container mt-3">
    <h3>Laporan Data Mata Pelajaran</h3>
    
    <div class="card mb-3">
        <div class="card-body">
             <form action="<?= BASEURL; ?>/laporan/mapel" method="post" target="_blank">
                 <button class="btn btn-outline-primary" type="submit" name="cetak"><i class="bi bi-printer"></i> Cetak Laporan</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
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
        </div>
    </div>
</div>
