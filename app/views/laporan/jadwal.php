<div class="container mt-3">
    <h3>Laporan Jadwal Pelajaran</h3>
    
    <div class="card mb-3">
        <div class="card-body">
            <form action="<?= BASEURL; ?>/laporan/jadwal" method="post" target="_blank">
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

    <?php if(!empty($data['jadwal'])) : ?>
        <div class="card">
            <div class="card-body">
                 <!-- Grouping by Day could be nice, but table list is fine for now -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Ruangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['jadwal'] as $jadwal) : ?>
                            <tr>
                                <td><?= $jadwal['hari']; ?></td>
                                <td>
                                    <?php 
                                        if(isset($jadwal['nama_sesi'])) {
                                            echo $jadwal['nama_sesi'] . " (" . $jadwal['jam_mulai_sesi'] . " - " . $jadwal['jam_selesai_sesi'] . ")";
                                        } else {
                                            echo $jadwal['jam_mulai'] . " - " . $jadwal['jam_selesai'];
                                        }
                                    ?>
                                </td>
                                <td><?= $jadwal['nama_mapel']; ?></td>
                                <td><?= $jadwal['nama_guru']; ?></td>
                                <td><?= $jadwal['ruangan']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif(isset($data['filter']['id_kelas'])) : ?>
        <div class="alert alert-info">Tidak ada jadwal pelajaran untuk kelas ini.</div>
    <?php endif; ?>
</div>
