<div class="container mt-3">

    <div class="row">
        <div class="col-6">
            <h3>Jadwal Pelajaran</h3>
            <button type="button" class="btn btn-primary mb-2 tombolTambahDataJadwal" data-bs-toggle="modal" data-bs-target="#formModalJadwal">
                Tambah Data Jadwal
            </button>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-8">
            <form action="<?= BASEURL; ?>/jadwal/cari" method="post" class="d-flex">
                <select class="form-select me-2" name="id_kelas">
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach($data['kelas'] as $k) : ?>
                        <option value="<?= $k['id']; ?>"><?= $k['nama_kelas']; ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary" type="submit" id="tombolCari">Cari</button>
                <a href="<?= BASEURL; ?>/jadwal" class="btn btn-secondary ms-1">Reset</a>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?php Flasher::flash(); ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Ruangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['jadwal'])) : ?>
                        <tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>

                    <?php foreach( $data['jadwal'] as $j ) : ?>
                    <tr>
                        <td><?= $j['hari']; ?></td>
                        <td>
                            <?php if(isset($j['nama_sesi']) && $j['nama_sesi']) : ?>
                                <?= $j['nama_sesi']; ?> <br>
                                <small class="text-muted"><?= substr($j['jam_mulai_sesi'], 0, 5); ?> - <?= substr($j['jam_selesai_sesi'], 0, 5); ?></small>
                            <?php else : ?>
                                <?= substr($j['jam_mulai'], 0, 5); ?> - <?= substr($j['jam_selesai'], 0, 5); ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $j['nama_kelas']; ?></td>
                        <td><?= $j['nama_mapel']; ?></td>
                        <td><?= $j['nama_guru']; ?></td>
                        <td><?= $j['ruangan']; ?></td>
                        <td>
                            <a href="<?= BASEURL; ?>/jadwal/ubah/<?= $j['id']; ?>" class="badge bg-success tampilModalUbahJadwal" data-bs-toggle="modal" data-bs-target="#formModalJadwal" data-id="<?= $j['id']; ?>">ubah</a>
                            <a href="<?= BASEURL; ?>/jadwal/hapus/<?= $j['id']; ?>" class="badge bg-danger" onclick="return confirm('yakin?');">hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="formModalJadwal" tabindex="-1" aria-labelledby="judulModalJadwal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalJadwal">Tambah Data Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="<?= BASEURL; ?>/jadwal/tambah" method="post">
            <input type="hidden" name="id" id="id_jadwal">
            
            <div class="mb-3">
                <label for="hari" class="form-label">Hari</label>
                <select class="form-select" id="hari" name="hari" required>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="id_jam" class="form-label">Jam Pelajaran</label>
                <select class="form-select" id="id_jam" name="id_jam" required>
                    <option value="">Pilih Jam</option>
                    <?php foreach($data['jam'] as $jam) : ?>
                        <option value="<?= $jam['id']; ?>"><?= $jam['nama_sesi']; ?> (<?= substr($jam['jam_mulai'], 0, 5); ?> - <?= substr($jam['jam_selesai'], 0, 5); ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="id_kelas" class="form-label">Kelas</label>
                <select class="form-select" id="id_kelas" name="id_kelas" required>
                    <option value="">Pilih Kelas</option>
                    <?php foreach($data['kelas'] as $k) : ?>
                        <option value="<?= $k['id']; ?>"><?= $k['nama_kelas']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                <select class="form-select" id="id_mapel" name="id_mapel" required>
                    <option value="">Pilih Mapel</option>
                    <?php foreach($data['mapel'] as $m) : ?>
                        <option value="<?= $m['id']; ?>"><?= $m['nama_mapel']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="id_guru" class="form-label">Guru Pengajar</label>
                <select class="form-select" id="id_guru" name="id_guru" required>
                    <option value="">Pilih Guru</option>
                    <?php foreach($data['guru'] as $g) : ?>
                        <option value="<?= $g['id']; ?>"><?= $g['nama_guru']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="ruangan" class="form-label">Ruangan</label>
                <input type="text" class="form-control" id="ruangan" name="ruangan" placeholder="Contoh: R.101" required>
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
