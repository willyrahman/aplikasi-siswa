<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Daftar Absensi</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataAbsensi" data-bs-toggle="modal" data-bs-target="#formModalAbsensi">
                Tambah Data Absensi
            </button>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <form action="<?= BASEURL; ?>/absensi/cari" method="post">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari data absensi (Nama Siswa)..." name="keyword" id="keyword" autocomplete="off">
                    <button class="btn btn-primary" type="submit" id="tombolCari">Cari</button>
                    <a href="<?= BASEURL; ?>/absensi" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['absensi'])) : ?>
                        <tr><td colspan="6" class="text-center">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>

                    <?php foreach( $data['absensi'] as $a ) : ?>
                    <tr>
                        <td><?= $a['id']; ?></td>
                        <td><?= $a['nama_siswa']; ?> (<?= $a['nis']; ?>)</td>
                        <td><?= $a['nama_kelas']; ?></td>
                        <td><?= $a['tanggal']; ?></td>
                        <td>
                            <?php 
                                $badgeClass = 'bg-secondary';
                                if($a['keterangan'] == 'Hadir') $badgeClass = 'bg-success';
                                elseif($a['keterangan'] == 'Izin') $badgeClass = 'bg-warning';
                                elseif($a['keterangan'] == 'Sakit') $badgeClass = 'bg-info';
                                elseif($a['keterangan'] == 'Alpha') $badgeClass = 'bg-danger';
                            ?>
                            <span class="badge <?= $badgeClass; ?>"><?= $a['keterangan']; ?></span>
                        </td>
                        <td>
                            <a href="<?= BASEURL; ?>/absensi/ubah/<?= $a['id']; ?>" class="badge bg-success tampilModalUbahAbsensi" data-bs-toggle="modal" data-bs-target="#formModalAbsensi" data-id="<?= $a['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/absensi/hapus/<?= $a['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalAbsensi" tabindex="-1" aria-labelledby="judulModalAbsensi" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalAbsensi">Tambah Data Absensi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/absensi/tambah" method="post">
            <input type="hidden" name="id" id="id_absensi">
            
            <div class="mb-3">
                <label for="id_siswa" class="form-label">Siswa</label>
                <select class="form-select" id="id_siswa" name="id_siswa" required>
                    <option value="">Pilih Siswa</option>
                    <?php foreach($data['siswa'] as $s) : ?>
                        <option value="<?= $s['id']; ?>"><?= $s['nama_siswa']; ?> (<?= $s['nama_kelas']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <select class="form-select" id="keterangan" name="keterangan">
                    <option value="Hadir">Hadir</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Izin">Izin</option>
                    <option value="Alpha">Alpha</option>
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
