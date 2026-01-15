<div class="container mt-3">
    <h3>Laporan Absensi</h3>
    <div class="card mb-3">
        <div class="card-body">
            <form action="<?= BASEURL; ?>/laporan/absensi" method="post" class="row g-3">
                <input type="hidden" name="filter" value="1">
                <div class="col-md-4">
                    <label for="id_kelas" class="form-label">Kelas</label>
                    <select class="form-select" name="id_kelas" required>
                        <option value="">Pilih Kelas</option>
                        <?php foreach($data['kelas'] as $k) : ?>
                            <option value="<?= $k['id']; ?>" <?= (isset($data['filter']['id_kelas']) && $data['filter']['id_kelas'] == $k['id']) ? 'selected' : ''; ?>><?= $k['nama_kelas']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="bulan" class="form-label">Bulan</label>
                    <select class="form-select" name="bulan" required>
                        <?php 
                        $months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        foreach($months as $num => $name) : ?>
                            <option value="<?= $num; ?>" <?= (isset($data['filter']['bulan']) && $data['filter']['bulan'] == $num) ? 'selected' : ''; ?>><?= $name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="tahun" class="form-label">Tahun</label>
                    <input type="number" class="form-control" name="tahun" value="<?= isset($data['filter']['tahun']) ? $data['filter']['tahun'] : date('Y'); ?>" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php if(isset($_POST['filter'])) : ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            Hasil Laporan
            <form action="<?= BASEURL; ?>/laporan/absensi" method="post" target="_blank">
                <input type="hidden" name="cetak" value="1">
                <input type="hidden" name="id_kelas" value="<?= $data['filter']['id_kelas']; ?>">
                <input type="hidden" name="bulan" value="<?= $data['filter']['bulan']; ?>">
                <input type="hidden" name="tahun" value="<?= $data['filter']['tahun']; ?>">
                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-printer"></i> Cetak PDF</button>
            </form>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['absensi'])) : ?>
                        <tr><td colspan="4" class="text-center">Tidak ada data absensi untuk periode ini.</td></tr>
                    <?php else : ?>
                        <?php $no=1; foreach($data['absensi'] as $row) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama_siswa']; ?></td>
                            <td><?= $row['tanggal']; ?></td>
                            <td><?= $row['keterangan']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
