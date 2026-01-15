<div class="container mt-3">
    <h3>Laporan Poin Prestasi</h3>
    
    <div class="card mb-3">
        <div class="card-body">
             <form action="<?= BASEURL; ?>/laporan/prestasi" method="post" target="_blank">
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

    <?php if(!empty($data['poin'])) : ?>
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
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
                                <td class="text-success">+<?= $p['skor']; ?></td>
                                <td><?= $p['keterangan']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif(isset($data['filter']['id_kelas'])) : ?>
        <div class="alert alert-info">Tidak ada data prestasi untuk kelas ini.</div>
    <?php endif; ?>
</div>
