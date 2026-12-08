# Sistem Informasi Pengelolaan Presensi Guru

Sistem informasi presensi guru dan karyawan berbasis web untuk **YPK Teruna Bangsa Yogyakarta** (unit SD serta KB & TK). Presensi dilakukan dari telepon genggam masing-masing dengan **pengenalan wajah, deteksi kedipan mata, dan pembatasan lokasi (geofencing)**. Data presensi diolah menjadi rekap bulanan format yayasan dan laporan pendukung **Penilaian Kinerja Guru (PKG)**.

Dikembangkan sebagai bagian dari skripsi:

> *Sistem Informasi Pengelolaan Presensi Guru Berbasis Web untuk Mendukung Penilaian Kinerja Guru pada YPK Teruna Bangsa Yogyakarta*

**Versi yang dibahas dalam naskah skripsi:** tag [`v1.0-skripsi`](../../tree/v1.0-skripsi)

---

## Fitur utama

| Peran | Fitur |
|---|---|
| **Pegawai** (guru, karyawan, tendik) | Presensi datang dan pulang dengan pengenalan wajah + kedipan mata + radius lokasi; pengajuan izin, sakit, dan lembur beserta bukti; riwayat presensi; notifikasi |
| **Administrator** | Data pegawai dan impor Excel; pendaftaran wajah (tiga foto dengan persetujuan biometrik); kalender akademik dan impor Excel (agenda rutin, libur nasional, hari kerja tambahan); jam kerja per unit/kategori dan jam kerja khusus pegawai; koreksi presensi; surat tugas dengan tanda tangan digital; rekap presensi; pengaturan sistem |
| **Kepala Sekolah** | Persetujuan izin, sakit, lembur, dan surat tugas; pemantauan kehadiran unit; rekap presensi; Laporan PKG |
| **Ketua Yayasan** | Persetujuan pengajuan kepala sekolah dan surat tugas; ringkasan kehadiran seluruh unit; rekap dan Laporan PKG |

Fitur pendukung:

- Rekap bulanan mengikuti periode penggajian yayasan (tanggal 26 – 25) dan dapat diunduh dalam format Excel/PDF.
- Penjadwal otomatis: pengingat presensi, penutupan hari (status alpa), dan rekap mingguan.
- Status presensi: Hadir, Terlambat, Pulang Cepat, Izin, Sakit, Dinas, Alpa, Libur.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.3 |
| Basis data | MySQL 8 |
| Antarmuka | Blade, Tailwind CSS 4, Vite, ikon Lucide |
| Pengenalan wajah | [face-api.js](https://github.com/vladmandic/face-api) (pencocokan 1:N, jarak Euclidean) dan deteksi kedipan dengan Eye Aspect Ratio (EAR) |
| Lokasi | Geolocation API peramban dan rumus Haversine |
| Dokumen | PhpSpreadsheet (Excel), DomPDF (PDF) |

## Struktur folder penting

```
app/
├── Console/Commands/      # presensi:pengingat, presensi:tutup-hari, presensi:rekap-mingguan
├── Http/Controllers/      # controller pegawai, kepala sekolah, ketua yayasan
│   └── Admin/             # controller khusus administrator
├── Models/
└── Services/              # logika bisnis (presensi, kalender, rekap, dll.)
config/
├── kalender.php           # daftar agenda rutin kalender akademik
├── libur_nasional.php     # data libur nasional dan cuti bersama
├── menu.php               # menu per peran
└── rekap.php              # pengaturan rekap
database/
├── migrations/
└── seeders/               # data master dan akun uji
public/models/             # bobot model face-api.js
resources/
├── js/wajah.js            # pengenalan wajah dan deteksi kedipan
└── views/                 # tampilan Blade
routes/
├── web.php
└── console.php            # jadwal perintah otomatis
```

## Menjalankan di komputer lokal

### Kebutuhan

- PHP 8.3 (ekstensi `gd`, `zip`, `mbstring`, `pdo_mysql`)
- Composer 2
- Node.js 20 atau lebih baru
- MySQL 8 (misalnya melalui Laragon atau XAMPP)

### Langkah instalasi

```bash
git clone https://github.com/yesha-23/presensi-guru.git
cd presensi-guru

composer install
npm install

cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Ubah bagian basis data di `.env`:

```env
APP_NAME="Presensi Guru"
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presensi_guru
DB_USERNAME=root
DB_PASSWORD=
```

Buat basis data `presensi_guru`, lalu jalankan:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk pengembangan (server, antrean, log, dan Vite sekaligus):

```bash
composer run dev
```

### Penjadwal dan antrean

```bash
php artisan queue:work          # memproses notifikasi
php artisan schedule:work       # menjalankan jadwal otomatis (lokal)
```

Perintah dapat juga dijalankan manual, misalnya:

```bash
php artisan presensi:tutup-hari --tanggal=2026-11-20
php artisan presensi:pengingat
```

### Mencoba dari telepon genggam

Kamera dan lokasi pada peramban hanya dapat digunakan melalui **HTTPS**. Untuk mencoba dari telepon genggam, gunakan tunnel HTTPS, misalnya Cloudflare Tunnel:

```bash
cloudflared tunnel --url http://127.0.0.1:8000
```

Lalu sesuaikan `APP_URL` di `.env` dengan alamat tunnel.

## Akun uji

`php artisan migrate --seed` membuat akun uji berikut. Login dapat memakai NIP atau email.

| Peran | NIP |
|---|---|
| Administrator | ADM001 |
| Kepala Sekolah SD | KS001 |
| Kepala Sekolah KB & TK | KS002 |
| Ketua Yayasan | KY001 |
| Guru SD | GR001 |
| Tendik KB & TK | TD001 |

Kata sandi awal akun uji tercantum di `database/seeders/AkunUjiSeeder.php`. Akun ini hanya untuk pengujian; **jangan menjalankan seeder akun uji pada server produksi**.

## Pengujian

- **Black box**: 248 skenario (231 fungsional dan 17 keamanan) dengan teknik Equivalence Partitioning dan Boundary Value Analysis, seluruhnya lulus.
- **Usabilitas**: 6 responden, 50 percobaan tugas. Success rate 97,00%, efisiensi 88,84%, tingkat error 6,00%. Skor PSSUQ: SYSUSE 4,69; INFOQUAL 4,58; INTERQUAL 4,67; OVERALL 4,65.

## Privasi data

Repositori ini **tidak** memuat data asli pegawai, foto/deskriptor wajah, maupun berkas `.env`. Data wajah disimpan sebagai deskriptor numerik setelah pegawai memberikan persetujuan biometrik.