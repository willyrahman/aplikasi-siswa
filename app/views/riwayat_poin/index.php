<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Riwayat Poin Siswa</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataRiwayat" data-bs-toggle="modal" data-bs-target="#formModalRiwayat">
                Catat Poin Siswa
            </button>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <form action="<?= BASEURL; ?>/riwayatpoin/cari" method="post">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari nama siswa..." name="keyword" id="keyword" autocomplete="off">
                    <button class="btn btn-primary" type="submit" id="tombolCari">Cari</button>
                    <a href="<?= BASEURL; ?>/riwayatpoin" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?php Flasher::flash(); ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Kategori Poin</th>
                        <th>Jenis</th>
                        <th>Skor</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['riwayat'])) : ?>
                        <tr><td colspan="8" class="text-center">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>

                    <?php foreach( $data['riwayat'] as $r ) : ?>
                    <tr>
                        <td><?= $r['tanggal']; ?></td>
                        <td><?= $r['nama_siswa']; ?> <br> <small class="text-muted"><?= $r['nis']; ?></small></td>
                        <td><?= $r['nama_kelas']; ?></td>
                        <td><?= $r['nama_poin']; ?></td>
                        <td>
                            <?php if($r['jenis'] == 'Prestasi') : ?>
                                <span class="badge bg-success">Prestasi</span>
                            <?php else : ?>
                                <span class="badge bg-danger">Pelanggaran</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $r['skor']; ?></td>
                        <td><?= $r['keterangan']; ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/riwayatpoin/ubah/<?= $r['id']; ?>" class="badge bg-success tampilModalUbahRiwayat" data-bs-toggle="modal" data-bs-target="#formModalRiwayat" data-id="<?= $r['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/riwayatpoin/hapus/<?= $r['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalRiwayat" tabindex="-1" aria-labelledby="judulModalRiwayat" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalRiwayat">Catat Poin Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/riwayatpoin/tambah" method="post">
            <input type="hidden" name="id" id="id_riwayat">
            
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
            </div>

            <div class="mb-3">
                <label for="id_siswa" class="form-label">Siswa</label>
                <select class="form-select" id="id_siswa" name="id_siswa" required>
                    <option value="">Pilih Siswa</option>
                    <?php foreach($data['siswa'] as $s) : ?>
                        <option value="<?= $s['id']; ?>"><?= $s['nama_siswa']; ?> (<?= $s['nis']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="id_kategori_poin" class="form-label">Jenis Poin / Pelanggaran</label>
                <select class="form-select" id="id_kategori_poin" name="id_kategori_poin" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach($data['kategori'] as $k) : ?>
                        <option value="<?= $k['id']; ?>"><?= $k['nama_poin']; ?> [<?= $k['jenis']; ?>] (Skor: <?= $k['skor']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
            </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Simpan Data</button>
        </form>
      </div>
    </div>
  </div>
</div>
