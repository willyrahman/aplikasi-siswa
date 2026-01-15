<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Pengaturan Jam Pelajaran</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataJam" data-bs-toggle="modal" data-bs-target="#formModalJam">
                Tambah Sesi Jam
            </button>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <form action="<?= BASEURL; ?>/jam/cari" method="post">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari sesi..." name="keyword" id="keyword" autocomplete="off">
                    <button class="btn btn-primary" type="submit" id="tombolCari">Cari</button>
                    <a href="<?= BASEURL; ?>/jam" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-8">
            <?php Flasher::flash(); ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Keterangan Sesi</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['jam'])) : ?>
                        <tr><td colspan="5" class="text-center">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>

                    <?php $no = 1; foreach( $data['jam'] as $j ) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $j['nama_sesi']; ?></td>
                        <td><?= substr($j['jam_mulai'], 0, 5); ?></td>
                        <td><?= substr($j['jam_selesai'], 0, 5); ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/jam/ubah/<?= $j['id']; ?>" class="badge bg-success tampilModalUbahJam" data-bs-toggle="modal" data-bs-target="#formModalJam" data-id="<?= $j['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/jam/hapus/<?= $j['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalJam" tabindex="-1" aria-labelledby="judulModalJam" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalJam">Tambah Sesi Jam</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/jam/tambah" method="post">
            <input type="hidden" name="id" id="id_jam">
            
            <div class="mb-3">
                <label for="nama_sesi" class="form-label">Nama/Keterangan Sesi</label>
                <input type="text" class="form-control" id="nama_sesi" name="nama_sesi" placeholder="Contoh: Jam Ke-1" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jam_mulai" class="form-label">Jam Mulai</label>
                    <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jam_selesai" class="form-label">Jam Selesai</label>
                    <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required>
                </div>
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
