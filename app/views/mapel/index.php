<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Daftar Mata Pelajaran</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataMapel" data-bs-toggle="modal" data-bs-target="#formModalMapel">
                Tambah Data Mapel
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-8">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Mapel</th>
                        <th>Kode Mapel</th>
                        <th>Guru Pengampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach( $data['mapel'] as $m ) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $m['nama_mapel']; ?></td>
                        <td><?= $m['kode_mapel']; ?></td>
                        <td><?= $m['guru_pengampu']; ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/mapel/ubah/<?= $m['id']; ?>" class="badge bg-success tampilModalUbahMapel" data-bs-toggle="modal" data-bs-target="#formModalMapel" data-id="<?= $m['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/mapel/hapus/<?= $m['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalMapel" tabindex="-1" aria-labelledby="judulModalMapel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalMapel">Tambah Data Mapel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/mapel/tambah" method="post">
            <input type="hidden" name="id" id="id_mapel">
            
            <div class="mb-3">
                <label for="nama_mapel" class="form-label">Nama Mapel</label>
                <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" required>
            </div>

            <div class="mb-3">
                <label for="kode_mapel" class="form-label">Kode Mapel</label>
                <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" required>
            </div>

            <div class="mb-3">
                <label for="guru_pengampu" class="form-label">Guru Pengampu</label>
                <input type="text" class="form-control" id="guru_pengampu" name="guru_pengampu">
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
