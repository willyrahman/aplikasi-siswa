<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Data Kategori Poin</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataKategoriPoin" data-bs-toggle="modal" data-bs-target="#formModalKategoriPoin">
                Tambah Kategori Poin
            </button>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <form action="<?= BASEURL; ?>/kategoripoin/cari" method="post">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari poin..." name="keyword" id="keyword" autocomplete="off">
                    <button class="btn btn-primary" type="submit" id="tombolCari">Cari</button>
                    <a href="<?= BASEURL; ?>/kategoripoin" class="btn btn-secondary">Reset</a>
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
                        <th>No</th>
                        <th>Nama Poin / Pelanggaran</th>
                        <th>Jenis</th>
                        <th>Skor</th>
                        <th>Sanksi (Jika Pelanggaran)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['kategori_poin'])) : ?>
                        <tr><td colspan="6" class="text-center">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>

                    <?php $no = 1; foreach( $data['kategori_poin'] as $kp ) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $kp['nama_poin']; ?></td>
                        <td>
                            <?php if($kp['jenis'] == 'Prestasi') : ?>
                                <span class="badge bg-success">Prestasi</span>
                            <?php else : ?>
                                <span class="badge bg-danger">Pelanggaran</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $kp['skor']; ?></td>
                        <td><?= $kp['sanksi'] ?? '-'; ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/kategoripoin/ubah/<?= $kp['id']; ?>" class="badge bg-success tampilModalUbahKategoriPoin" data-bs-toggle="modal" data-bs-target="#formModalKategoriPoin" data-id="<?= $kp['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/kategoripoin/hapus/<?= $kp['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalKategoriPoin" tabindex="-1" aria-labelledby="judulModalKategoriPoin" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalKategoriPoin">Tambah Data Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/kategoripoin/tambah" method="post">
            <input type="hidden" name="id" id="id_kategori_poin">
            
            <div class="mb-3">
                <label for="nama_poin" class="form-label">Nama Poin / Pelanggaran</label>
                <input type="text" class="form-control" id="nama_poin" name="nama_poin" required>
            </div>

            <div class="mb-3">
                <label for="jenis" class="form-label">Jenis</label>
                <select class="form-select" id="jenis" name="jenis" required>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Pelanggaran">Pelanggaran</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="skor" class="form-label">Skor Poin</label>
                <input type="number" class="form-control" id="skor" name="skor" required>
            </div>

            <div class="mb-3">
                <label for="sanksi" class="form-label">Sanksi (Opsional)</label>
                <input type="text" class="form-control" id="sanksi" name="sanksi" placeholder="Contoh: SP1, Skorsing, dll">
            </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Tambah Data</button>
        </form>
      </div>
    </div>
  </div>
</div>
