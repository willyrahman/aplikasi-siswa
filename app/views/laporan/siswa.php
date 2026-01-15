<div class="container mt-3">
    <h3>Laporan Data Siswa</h3>
    
    <div class="card mb-3">
        <div class="card-body">
            <form action="<?= BASEURL; ?>/laporan/siswa" method="post" target="_blank">
                <div class="input-group mb-3">
                    <select class="form-select" name="id_kelas" required>
                        <option value="">Pilih Kelas</option>
                        <?php foreach($data['kelas'] as $kelas) : ?>
                            <option value="<?= $kelas['id']; ?>" <?= (isset($data['filter']['id_kelas']) && $data['filter']['id_kelas'] == $kelas['id']) ? 'selected' : ''; ?>>
                                <?= $kelas['nama_kelas']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-outline-secondary" type="submit" name="filter" formtarget="_self">Tampilkan</button>
                    <button class="btn btn-outline-primary" type="submit" name="cetak"><i class="bi bi-printer"></i> Cetak</button>
                </div>
            </form>
        </div>
    </div>

    <?php if(!empty($data['siswa'])) : ?>
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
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
                                <td><?= $siswa['nama_kelas']; ?></td>
                                <td><?= $siswa['alamat']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif(isset($data['filter']['id_kelas'])) : ?>
        <div class="alert alert-info">Tidak ada data siswa untuk kelas ini.</div>
    <?php endif; ?>
</div>
