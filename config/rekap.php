<?php

/*
 * Format kolom rekap bulanan per unit (mengikuti format Excel yang dipakai sekolah).
 * Setiap kolom: [judul, satuan, isi, keterangan]
 *   isi        = kunci nilai yang dihitung sistem (hadir, dnas, tlat, lemb, kdlm, kklr),
 *                atau null = kolom diisi bagian administrasi di Excel (di luar lingkup sistem).
 *   keterangan = arti singkatan kolom, ditampilkan sebagai tooltip saat judul kolom
 *                diarahkan kursor / diketuk (masukan dosen pembimbing 2, 27 Nov 2026).
 * Kolom No, Nama, dan KETERANGAN selalu ada di awal/akhir.
 * Unit selain KBTK (SD, Yayasan, semua unit) memakai format SD.
 */

return [
    'format' => [
        'SD' => [
            'judul'    => 'REKAP PRESENSI GURU DAN STAF',
            'subjudul' => 'SD TERUNA BANGSA',
            'kolom'    => [
                ['MSUK', 'hari', 'hadir', 'Jumlah hari masuk (hadir) pada periode rekap.'],
                ['DNAS', 'hari', 'dnas', 'Jumlah hari bertugas berdasarkan surat tugas dari Dinas.'],
                ['TLAT', 'jam', 'tlat', 'Total waktu keterlambatan dalam jam, dibulatkan sesuai Pengaturan Rekap.'],
                ['LEMB', 'jam', 'lemb', 'Total jam lembur yang diakui, dibulatkan sesuai Pengaturan Rekap.'],
                ['DGTI', 'jam', null, 'Jam mengajar yang digantikan oleh guru lain.'],
                ['PGTI', 'jam', null, 'Jam menggantikan mengajar guru lain.'],
                ['LJAM', 'JP', null, 'Kelebihan jam mengajar dalam jam pelajaran (JP).'],
                ['Ekskul', 'jaga', null, 'Jumlah menjaga kegiatan ekstrakurikuler.'],
                ['Ekskul', 'ajar ×', null, 'Jumlah kali mengajar kegiatan ekstrakurikuler.'],
                ['KDLM', 'hari', 'kdlm', 'Jumlah hari kegiatan atau tugas di dalam sekolah berdasarkan surat tugas.'],
                ['KKLR', 'hari', 'kklr', 'Jumlah hari kegiatan atau tugas di luar sekolah berdasarkan surat tugas.'],
            ],
        ],

        // Sumber: FORMAT REKAPAN PRESENSI KB-TK TERUNA BANGSA.xlsx (dari Kepala KB & TK, Nov 2026)
        'KBTK' => [
            'judul'    => 'REKAP PRESENSI GURU & STAF',
            'subjudul' => 'KB-TK TERUNA BANGSA',
            'kolom'    => [
                ['HARI MASUK', 'hari', 'hadir', 'Jumlah hari masuk (hadir) pada periode rekap.'],
                ['DNAS', 'hari', 'dnas', 'Jumlah hari bertugas berdasarkan surat tugas dari Dinas.'],
                ['TLBT', 'jam', 'tlat', 'Total waktu keterlambatan dalam jam, dibulatkan sesuai Pengaturan Rekap.'],
                ['LMBR', 'jam', 'lemb', 'Total jam lembur yang diakui, dibulatkan sesuai Pengaturan Rekap.'],
                ['DGTI', 'jam', null, 'Jam mengajar yang digantikan oleh guru lain.'],
                ['PGTI', 'jam', null, 'Jam menggantikan mengajar guru lain.'],
                ['LBJM', 'jam', null, 'Kelebihan jam mengajar.'],
                ['KGDL', 'hari', 'kdlm', 'Jumlah hari kegiatan atau tugas di dalam sekolah berdasarkan surat tugas.'],
                ['KGLR', 'hari', 'kklr', 'Jumlah hari kegiatan atau tugas di luar sekolah berdasarkan surat tugas.'],
                ['Mengajar Ekstra', 'jam', null, 'Jam mengajar kegiatan ekstrakurikuler.'],
                ['Pendamping Ekstra di KB-TK', 'jam', null, 'Jam mendampingi kegiatan ekstrakurikuler di KB-TK.'],
                ['Pendamping Kelas Extention', 'jam', null, 'Jam mendampingi kelas extention.'],
            ],
        ],
    ],
];