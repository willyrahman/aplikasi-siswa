<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Daftar Guru</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataGuru" data-bs-toggle="modal" data-bs-target="#formModalGuru">
                Tambah Data Guru
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-8">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Mapel Ampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach( $data['guru'] as $g ) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $g['nip']; ?></td>
                        <td><?= $g['nama_guru']; ?></td>
                        <td><?= $g['mapel_ampu']; ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/guru/ubah/<?= $g['id']; ?>" class="badge bg-success tampilModalUbahGuru" data-bs-toggle="modal" data-bs-target="#formModalGuru" data-id="<?= $g['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/guru/hapus/<?= $g['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalGuru" tabindex="-1" aria-labelledby="judulModalGuru" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalGuru">Tambah Data Guru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/guru/tambah" method="post">
            <input type="hidden" name="id" id="id_guru">
            
            <div class="mb-3">
                <label for="nip" class="form-label">NIP</label>
                <input type="text" class="form-control" id="nip" name="nip" required>
            </div>

            <div class="mb-3">
                <label for="nama_guru" class="form-label">Nama Guru</label>
                <input type="text" class="form-control" id="nama_guru" name="nama_guru" required>
            </div>

            <div class="mb-3">
                <label for="mapel_ampu" class="form-label">Mapel Ampu</label>
                <input type="text" class="form-control" id="mapel_ampu" name="mapel_ampu">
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
