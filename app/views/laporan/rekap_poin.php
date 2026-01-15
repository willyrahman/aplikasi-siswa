<div class="container mt-3">
    <h3>Laporan Rekap Total Poin</h3>
    
    <div class="card mb-3">
        <div class="card-body">
             <form action="<?= BASEURL; ?>/laporan/rekap_poin" method="post" target="_blank">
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

    <?php if(isset($data['rekap']) && !empty($data['rekap'])) : ?>
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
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
                                <td class="text-danger"><?= $r['total_pelanggaran']; ?></td>
                                <td class="text-success"><?= $r['total_prestasi']; ?></td>
                                <td class="fw-bold <?= ($akhir < 0) ? 'text-danger' : 'text-success'; ?>"><?= $akhir; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif(isset($data['filter']['id_kelas'])) : ?>
        <div class="alert alert-info">Data tidak ditemukan.</div>
    <?php endif; ?>
</div>
