
$(function () {

    $('.tombolTambahData').on('click', function () {
        $('#judulModal').html('Tambah Data Kelas');
        $('.modal-footer button[type=submit]').html('Tambah Data');

        // Reset form
        $('#nama_kelas').val('');
        $('#wali_kelas').val('');
        $('#id').val('');

        // Change action url
        const baseUrl = window.location.origin + '/aplikasi%20siswa/public'; // Adjust base URL if needed or pass from PHP
        // Currently hardcoded somewhat or rely on PHP to set a global JS variable.
        // Better: store BASEURL in a global var in footer or header.
    });

    $('.tampilModalUbah').on('click', function () {
        $('#judulModal').html('Ubah Data Kelas');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        // The action URL needs to be changed for Update
        // Note: Using a slightly different approach. 
        // I'll grab the current action and just change the method part if I can, OR
        // simpler: The form action is set in PHP. 
        // Let's use a hidden input for ID and change the form action.

        const id = $(this).data('id');

        // We need the BASEURL from PHP.
        // Let's assume the user hasn't changed the folder name 'aplikasi siswa'
        // But better is to inject it.
        // For now I'll use a relative path or hardcoded string matching the config.
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/kelas/ubah');

        $.ajax({
            url: baseUrl + '/kelas/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nama_kelas').val(data.nama_kelas);
                $('#wali_kelas').val(data.wali_kelas);
                $('#id').val(data.id);
            }
        });
    });

    // Mapel Modal Logic
    $('.tombolTambahDataMapel').on('click', function () {
        $('#judulModalMapel').html('Tambah Data Mapel');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nama_mapel').val('');
        $('#kode_mapel').val('');
        $('#guru_pengampu').val('');
        $('#id_mapel').val('');
    });

    $('.tampilModalUbahMapel').on('click', function () {
        $('#judulModalMapel').html('Ubah Data Mapel');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/mapel/ubah');

        $.ajax({
            url: baseUrl + '/mapel/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nama_mapel').val(data.nama_mapel);
                $('#kode_mapel').val(data.kode_mapel);
                $('#guru_pengampu').val(data.guru_pengampu);
                $('#id_mapel').val(data.id);
            }
        });
    });

    // Siswa Modal Logic
    $('.tombolTambahDataSiswa').on('click', function () {
        $('#judulModalSiswa').html('Tambah Data Siswa');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nis').val('');
        $('#nama_siswa').val('');
        $('#jenis_kelamin').val('L');
        $('#alamat').val('');
        $('#id_kelas').val(''); // Should probably reset to first option or blank
        $('#id_siswa').val('');
    });

    $('.tampilModalUbahSiswa').on('click', function () {
        $('#judulModalSiswa').html('Ubah Data Siswa');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/siswa/ubah');

        $.ajax({
            url: baseUrl + '/siswa/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nis').val(data.nis);
                $('#nama_siswa').val(data.nama_siswa);
                $('#jenis_kelamin').val(data.jenis_kelamin);
                $('#alamat').val(data.alamat);
                $('#id_kelas').val(data.id_kelas);
                $('#id_siswa').val(data.id);
            }
        });
    });

    // Guru Modal Logic
    $('.tombolTambahDataGuru').on('click', function () {
        $('#judulModalGuru').html('Tambah Data Guru');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nip').val('');
        $('#nama_guru').val('');
        $('#mapel_ampu').val('');
        $('#id_guru').val('');
    });

    $('.tampilModalUbahGuru').on('click', function () {
        $('#judulModalGuru').html('Ubah Data Guru');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/guru/ubah');

        $.ajax({
            url: baseUrl + '/guru/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nip').val(data.nip);
                $('#nama_guru').val(data.nama_guru);
                $('#mapel_ampu').val(data.mapel_ampu);
                $('#id_guru').val(data.id);
            }
        });
    });

    // Absensi Modal Logic
    $('.tombolTambahDataAbsensi').on('click', function () {
        $('#judulModalAbsensi').html('Tambah Data Absensi');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#id_siswa').val('');
        $('#tanggal').val(new Date().toISOString().split('T')[0]);
        $('#keterangan').val('Hadir');
        $('#id_absensi').val('');
    });

    $('.tampilModalUbahAbsensi').on('click', function () {
        $('#judulModalAbsensi').html('Ubah Data Absensi');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/absensi/ubah');

        $.ajax({
            url: baseUrl + '/absensi/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#id_siswa').val(data.id_siswa);
                $('#tanggal').val(data.tanggal);
                $('#keterangan').val(data.keterangan);
                $('#id_absensi').val(data.id);
            }
        });
    });

    // Jadwal Modal Logic
    $('.tombolTambahDataJadwal').on('click', function () {
        $('#judulModalJadwal').html('Tambah Data Jadwal');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#hari').val('Senin');
        $('#id_jam').val('');
        $('#id_kelas').val('');
        $('#id_mapel').val('');
        $('#id_guru').val('');
        $('#ruangan').val('');
        $('#id_jadwal').val('');
    });

    $('.tampilModalUbahJadwal').on('click', function () {
        $('#judulModalJadwal').html('Ubah Data Jadwal');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/jadwal/ubah');

        $.ajax({
            url: baseUrl + '/jadwal/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#hari').val(data.hari);
                $('#id_jam').val(data.id_jam);
                $('#id_kelas').val(data.id_kelas);
                $('#id_mapel').val(data.id_mapel);
                $('#id_guru').val(data.id_guru);
                $('#ruangan').val(data.ruangan);
                $('#id_jadwal').val(data.id);
            }
        });
    });

    // Jam Modal Logic
    $('.tombolTambahDataJam').on('click', function () {
        $('#judulModalJam').html('Tambah Sesi Jam');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nama_sesi').val('');
        $('#jam_mulai').val('');
        $('#jam_selesai').val('');
        $('#id_jam').val('');
    });

    $('.tampilModalUbahJam').on('click', function () {
        $('#judulModalJam').html('Ubah Data Sesi');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/jam/ubah');

        $.ajax({
            url: baseUrl + '/jam/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nama_sesi').val(data.nama_sesi);
                $('#jam_mulai').val(data.jam_mulai);
                $('#jam_selesai').val(data.jam_selesai);
                $('#id_jam').val(data.id);
            }
        });
    });

    // Kategori Poin Modal Logic
    $('.tombolTambahDataKategoriPoin').on('click', function () {
        $('#judulModalKategoriPoin').html('Tambah Data Kategori');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nama_poin').val('');
        $('#jenis').val('Prestasi');
        $('#skor').val('');
        $('#sanksi').val('');
        $('#id_kategori_poin').val('');
    });

    $('.tampilModalUbahKategoriPoin').on('click', function () {
        $('#judulModalKategoriPoin').html('Ubah Data Kategori');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/kategoripoin/ubah');

        $.ajax({
            url: baseUrl + '/kategoripoin/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nama_poin').val(data.nama_poin);
                $('#jenis').val(data.jenis);
                $('#skor').val(data.skor);
                $('#sanksi').val(data.sanksi);
                $('#id_kategori_poin').val(data.id);
            }
        });
    });

    // Riwayat Poin Modal Logic
    $('.tombolTambahDataRiwayat').on('click', function () {
        $('#judulModalRiwayat').html('Catat Poin Siswa');
        $('.modal-footer button[type=submit]').html('Simpan Data');
        $('#tanggal').val(new Date().toISOString().split('T')[0]);
        $('#id_siswa').val('');
        $('#id_kategori_poin').val('');
        $('#keterangan').val('');
        $('#id_riwayat').val('');
    });

    $('.tampilModalUbahRiwayat').on('click', function () {
        $('#judulModalRiwayat').html('Ubah Catatan Poin');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/riwayatpoin/ubah');

        $.ajax({
            url: baseUrl + '/riwayatpoin/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#tanggal').val(data.tanggal);
                $('#id_siswa').val(data.id_siswa);
                $('#id_kategori_poin').val(data.id_kategori_poin);
                $('#keterangan').val(data.keterangan);
                $('#id_riwayat').val(data.id);
            }
        });
    });

    // Akun Modal Logic
    $('.tombolTambahDataAkun').on('click', function () {
        $('#judulModal').html('Tambah Data Akun');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nama_lengkap').val('');
        $('#username').val('');
        $('#password').val('');
        $('#role').val('siswa');
        $('#id').val('');
    });

    $('.tampilModalUbahAkun').on('click', function () {
        $('#judulModal').html('Ubah Data Akun');
        $('.modal-footer button[type=submit]').html('Ubah Data');

        const id = $(this).data('id');
        const baseUrl = 'http://localhost/aplikasi%20siswa/public';

        $('.modal-body form').attr('action', baseUrl + '/akun/ubah');

        $.ajax({
            url: baseUrl + '/akun/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nama_lengkap').val(data.nama_lengkap);
                $('#username').val(data.username);
                $('#password').val('');
                $('#role').val(data.role);
                $('#id').val(data.id);
            }
        });
    });

});
