<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Daftar Siswa</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataSiswa" data-bs-toggle="modal" data-bs-target="#formModalSiswa">
                Tambah Data Siswa
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>JK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach( $data['siswa'] as $s ) : ?>
                    <tr>
                        <td><?= $s['nis']; ?></td>
                        <td><img src="<?= BASEURL; ?>/img/<?= $s['foto']; ?>" width="50"></td>
                        <td><?= $s['nama_siswa']; ?></td>
                        <td><?= $s['nama_kelas']; ?></td>
                        <td><?= $s['jenis_kelamin']; ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/siswa/ubah/<?= $s['id']; ?>" class="badge bg-success tampilModalUbahSiswa" data-bs-toggle="modal" data-bs-target="#formModalSiswa" data-id="<?= $s['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/siswa/hapus/<?= $s['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalSiswa" tabindex="-1" aria-labelledby="judulModalSiswa" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalSiswa">Tambah Data Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/siswa/tambah" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id_siswa">
            
            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" class="form-control" id="foto" name="foto">
            </div>

            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" id="nis" name="nis" required>
            </div>

            <div class="mb-3">
                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" required>
            </div>

            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat"></textarea>
            </div>
            
            <div class="mb-3">
                <label for="id_kelas" class="form-label">Kelas</label>
                <select class="form-select" id="id_kelas" name="id_kelas">
                    <?php foreach($data['kelas'] as $k) : ?>
                        <option value="<?= $k['id']; ?>"><?= $k['nama_kelas']; ?></option>
                    <?php endforeach; ?>
                </select>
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
