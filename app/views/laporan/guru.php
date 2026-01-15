<div class="container mt-3">
    <h3>Laporan Data Guru</h3>
    
    <div class="card mb-3">
        <div class="card-body">
            <form action="<?= BASEURL; ?>/laporan/guru" method="post" target="_blank">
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
        </div>
    </div>
</div>
