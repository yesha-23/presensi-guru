<?php

/*
 * Daftar agenda rutin Kalender Akademik (masukan dosen pembimbing, 19 Nov 2026).
 * Dipakai oleh formulir "Tambah kegiatan" dan impor Excel agar nama, kategori,
 * dan berlaku untuk setiap agenda yang berulang selalu ditulis dengan format sama.
 *
 * Setiap agenda:
 *   nama          = nama baku yang disimpan dan tampil di kalender
 *   kategori      = salah satu KalenderService::KATEGORI
 *   berlaku_untuk = 'Guru dan Staf' atau 'Siswa'
 *   berlaku_bebas = true  -> berlaku_untuk hanya nilai awal, admin boleh mengganti
 *                   false -> dikunci (bawaan)
 *   keterangan    = (opsional) penjelasan singkatan, tampil di dropdown
 *   tanggal       = (opsional) tanggal tetap setiap tahun, format MM-DD
 *   jam_masuk, jam_pulang = (opsional) jam awal untuk Hari Kerja Tambahan
 *   alias         = (opsional) penulisan lain yang dikenali saat impor Excel
 *
 * Libur nasional dan cuti bersama tidak dimasukkan di sini;
 * datanya ada di config/libur_nasional.php (tombol "Libur nasional").
 * Agenda yang tidak ada di daftar dicatat lewat pilihan "Lainnya".
 */

return [
    'agenda_rutin' => [
        'Libur Sekolah' => [
            [
                'nama' => 'Libur Akhir Semester 1', 'kategori' => 'Libur Internal', 'berlaku_untuk' => 'Siswa',
                'keterangan' => 'libur siswa, pegawai tetap masuk',
                'alias' => ['Libur Semester 1', 'Libur Semester Gasal', 'Libur Semester Ganjil', 'Libur Akhir Semester Gasal', 'Libur Akhir Semester Ganjil'],
            ],
            [
                'nama' => 'Libur Akhir Tahun Ajaran', 'kategori' => 'Libur Internal', 'berlaku_untuk' => 'Siswa',
                'keterangan' => 'libur siswa, pegawai tetap masuk',
                'alias' => ['Libur Akhir Semester 2', 'Libur Semester 2', 'Libur Semester Genap', 'Libur Akhir Semester Genap', 'Libur Kenaikan Kelas'],
            ],
            [
                'nama' => 'Libur Pegawai Akhir Semester 1', 'kategori' => 'Libur Internal', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'tanggal guru dan staf ikut libur',
            ],
            [
                'nama' => 'Libur Pegawai Akhir Tahun Ajaran', 'kategori' => 'Libur Internal', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'tanggal guru dan staf ikut libur',
            ],
            [
                'nama' => 'Libur Akhir Ramadan', 'kategori' => 'Libur Internal', 'berlaku_untuk' => 'Siswa', 'berlaku_bebas' => true,
                'keterangan' => 'berlaku untuk dapat diatur',
                'alias' => ['Libur Ramadan', 'Libur Ramadhan', 'Libur Akhir Ramadhan', 'Libur Menjelang Idulfitri'],
            ],
        ],

        'Kegiatan Sekolah' => [
            ['nama' => 'Hari Pertama Masuk Sekolah', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'alias' => ['Hari Pertama Sekolah', 'Hari Pertama Masuk']],
            ['nama' => 'MPLS', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'Masa Pengenalan Lingkungan Sekolah', 'alias' => ['Masa Pengenalan Lingkungan Sekolah']],
            ['nama' => 'Ibadah Awal Bulan', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf'],
            ['nama' => 'Ibadah Natal', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'alias' => ['Perayaan Natal', 'Ibadah Perayaan Natal']],
            ['nama' => 'Ibadah Paskah', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'alias' => ['Perayaan Paskah', 'Ibadah Perayaan Paskah']],
            ['nama' => 'Sulingjar', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'alias' => ['Selinjar']],
            ['nama' => 'Pertemuan Orang Tua', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'alias' => ['Pertemuan Orang Tua Murid', 'Pertemuan Orang Tua Siswa', 'Pertemuan Orangtua']],
            ['nama' => 'Penerimaan Rapor', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'Laporan Hasil Belajar',
                'alias' => ['Penerimaan Raport', 'Pembagian Rapor', 'Pembagian Raport', 'Raport', 'Rapor', 'Laporan Hasil Belajar', 'Penerimaan Laporan Hasil Belajar']],
            ['nama' => 'ASTS', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'Asesmen Sumatif Tengah Semester', 'alias' => ['Asesmen Sumatif Tengah Semester']],
            ['nama' => 'PSAS', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'Penilaian Sumatif Akhir Semester', 'alias' => ['Penilaian Sumatif Akhir Semester']],
            ['nama' => 'PUT', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'Pertemuan Unit Terpadu', 'alias' => ['Pertemuan Unit Terpadu']],
            ['nama' => 'WBB', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'keterangan' => 'Waktu Belajar Bersama', 'alias' => ['Waktu Belajar Bersama']],
            ['nama' => 'Upacara Bendera', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf'],
            ['nama' => 'Lomba HUT RI dan Porsenitas', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'alias' => ['Lomba HUT RI', 'Porsenitas', 'Lomba HUT RI & Porsenitas']],
            ['nama' => 'PLS dan Kokurikuler', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf',
                'alias' => ['PLS & Kokurikuler', 'Kokurikuler']],
        ],

        'Peringatan Hari Besar' => [
            ['nama' => 'Hari Kartini', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '04-21'],
            ['nama' => 'Hari Pendidikan Nasional', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '05-02',
                'alias' => ['Hardiknas']],
            ['nama' => 'Hari Anak Nasional', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '07-23'],
            ['nama' => 'Hari Batik Nasional', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '10-02',
                'alias' => ['Hari Batik']],
            ['nama' => 'Hari Sumpah Pemuda', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '10-28',
                'alias' => ['Sumpah Pemuda']],
            ['nama' => 'Hari Pahlawan', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '11-10'],
            ['nama' => 'Hari Guru Nasional', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '11-25',
                'alias' => ['Hari Guru']],
            ['nama' => 'Hari Ibu', 'kategori' => 'Kegiatan Sekolah', 'berlaku_untuk' => 'Guru dan Staf', 'tanggal' => '12-22'],
        ],

        'Hari Kerja Tambahan' => [
            ['nama' => 'Rapat Sabtu', 'kategori' => 'Hari Kerja Tambahan', 'berlaku_untuk' => 'Guru dan Staf',
                'jam_masuk' => '08:00', 'jam_pulang' => '12:00', 'alias' => ['Rapat Hari Sabtu']],
        ],
    ],
];