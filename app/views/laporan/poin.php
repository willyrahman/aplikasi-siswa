<div class="container mt-3">
    <h3>Laporan Poin Siswa</h3>
    <div class="card mb-3">
        <div class="card-body">
            <form action="<?= BASEURL; ?>/laporan/poin" method="post" class="row g-3">
                <input type="hidden" name="filter" value="1">
                <div class="col-md-8">
                    <label for="id_kelas" class="form-label">Kelas</label>
                    <select class="form-select" name="id_kelas" required>
                        <option value="">Pilih Kelas</option>
                        <?php foreach($data['kelas'] as $k) : ?>
                            <option value="<?= $k['id']; ?>" <?= (isset($data['filter']['id_kelas']) && $data['filter']['id_kelas'] == $k['id']) ? 'selected' : ''; ?>><?= $k['nama_kelas']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php if(isset($_POST['filter'])) : ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            Hasil Laporan
            <form action="<?= BASEURL; ?>/laporan/poin" method="post" target="_blank">
                <input type="hidden" name="cetak" value="1">
                <input type="hidden" name="id_kelas" value="<?= $data['filter']['id_kelas']; ?>">
                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-printer"></i> Cetak PDF</button>
            </form>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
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
                        <tr><td colspan="7" class="text-center">Tidak ada data poin untuk kelas ini.</td></tr>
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
    </div>
    <?php endif; ?>
</div>
