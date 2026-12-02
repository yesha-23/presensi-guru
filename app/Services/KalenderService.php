<?php

namespace App\Services;

use App\Models\KalenderEvent;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class KalenderService
{
    public const KATEGORI = ['Libur Nasional', 'Cuti Bersama', 'Libur Internal', 'Kegiatan Sekolah', 'Hari Kerja Tambahan'];
    public const BERLAKU = ['Guru dan Staf', 'Siswa'];

    /** Entri yang berlaku untuk satu unit pada rentang tanggal (unit_id null = semua unit). */
    public function entri(?int $unitId, Carbon $mulai, Carbon $selesai): Collection
    {
        return KalenderEvent::query()
            ->where(fn ($q) => $q->whereNull('unit_id')->when($unitId, fn ($q) => $q->orWhere('unit_id', $unitId)))
            ->whereDate('tanggal_mulai', '<=', $selesai)
            ->whereDate('tanggal_selesai', '>=', $mulai)
            ->orderBy('tanggal_mulai')
            ->get();
    }

    public function hariKerja(): array
    {
        return array_map('intval', array_map('trim', explode(',', (string) Pengaturan::ambil('hari_kerja', '1,2,3,4,5'))));
    }

    /** Label hari kerja dari pengaturan (B7): "Senin–Jumat", "Senin–Kamis", "Senin, Rabu, dan Jumat". */
    public function labelHariKerja(): string
    {
        $nama = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $hari = collect($this->hariKerja())->filter(fn ($h) => isset($nama[$h]))->unique()->sort()->values();

        if ($hari->isEmpty()) {
            return '-';
        }

        $berurutan = $hari->last() - $hari->first() === $hari->count() - 1;
        if ($berurutan && $hari->count() >= 3) {
            return $nama[$hari->first()].'–'.$nama[$hari->last()];
        }

        $teks = $hari->map(fn ($h) => $nama[$h]);

        return $teks->count() <= 2
            ? $teks->implode(' dan ')
            : $teks->slice(0, -1)->implode(', ').', dan '.$teks->last();
    }

    /** Jenis hari guru & staf: 'hkt', 'kerja', 'libur', atau 'nonkerja' (HKT menang, lalu hari kerja, lalu libur). */
    public function jenisHari(Carbon $tanggal, Collection $entri): string
    {
        $berlaku = $entri->filter(fn ($e) => $e->berlaku_untuk === 'Guru dan Staf'
            && $tanggal->between($e->tanggal_mulai->copy()->startOfDay(), $e->tanggal_selesai->copy()->endOfDay()));

        if ($berlaku->contains('kategori', KalenderEvent::HARI_KERJA_TAMBAHAN)) {
            return 'hkt';
        }
        if (! in_array($tanggal->dayOfWeekIso, $this->hariKerja(), true)) {
            return 'nonkerja';
        }
        if ($berlaku->whereIn('kategori', KalenderEvent::KATEGORI_LIBUR)->isNotEmpty()) {
            return 'libur';
        }

        return 'kerja';
    }

    /** Hari efektif = hari kerja − libur guru & staf + hari kerja tambahan (SR-F26). */
    public function hariEfektif(?int $unitId, Carbon $mulai, Carbon $selesai): array
    {
        $entri = $this->entri($unitId, $mulai, $selesai);
        $hasil = ['kerja' => 0, 'libur' => 0, 'hkt' => 0];

        foreach (CarbonPeriod::create($mulai->copy()->startOfDay(), $selesai->copy()->startOfDay()) as $tanggal) {
            $jenis = $this->jenisHari($tanggal, $entri);
            if (isset($hasil[$jenis])) {
                $hasil[$jenis]++;
            }
        }

        return $hasil + ['total' => $hasil['kerja'] + $hasil['hkt']];
    }

    // ---------- Aturan validasi entri (dipakai form & impor) ----------

    public static function aturan(): array
    {
        $hkt = KalenderEvent::HARI_KERJA_TAMBAHAN;

        return [
            'nama'            => ['required', 'string', 'max:150'],
            'kategori'        => ['required', Rule::in(self::KATEGORI)],
            'berlaku_untuk'   => ['required', Rule::in(self::BERLAKU)],
            'unit_id'         => ['nullable', 'exists:units,id'],
            'tanggal_mulai'   => ['required', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
            'jam_masuk'       => ['nullable', "required_if:kategori,{$hkt}", 'date_format:H:i'],
            'jam_pulang'      => ['nullable', "required_if:kategori,{$hkt}", 'date_format:H:i', 'after:jam_masuk'],
        ];
    }

    public static function pesan(): array
    {
        return [
            'required'                       => ':attribute wajib diisi.',
            'max'                            => ':attribute maksimal :max karakter.',
            'in'                             => ':attribute tidak valid.',
            'unit_id.exists'                 => 'Unit harus Semua, SD, atau KBTK.',
            'tanggal_mulai.required'         => 'Tanggal wajib diisi.',
            'tanggal_selesai.required'       => 'Tanggal wajib diisi.',
            'date_format'                    => 'Format :attribute tidak dikenali.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai sebelum tanggal mulai.',
            'required_if'                    => ':attribute wajib diisi untuk Hari Kerja Tambahan.',
            'jam_pulang.after'               => 'Jam pulang harus setelah jam masuk.',
        ];
    }

    public static function atribut(): array
    {
        return [
            'nama' => 'Nama kegiatan', 'kategori' => 'Kategori', 'berlaku_untuk' => 'Berlaku untuk',
            'unit_id' => 'Unit', 'tanggal_mulai' => 'Tanggal mulai', 'tanggal_selesai' => 'Tanggal selesai',
            'jam_masuk' => 'Jam masuk', 'jam_pulang' => 'Jam pulang',
        ];
    }

    /** Hari Kerja Tambahan hanya masuk akal untuk guru & staf. */
    public static function cekTambahan(Validator $validator, array $data): void
    {
        if (($data['kategori'] ?? null) === KalenderEvent::HARI_KERJA_TAMBAHAN
            && ($data['berlaku_untuk'] ?? null) !== 'Guru dan Staf') {
            $validator->errors()->add('berlaku_untuk', 'Hari Kerja Tambahan harus berlaku untuk Guru dan Staf.');
        }
    }

    // ---------- Agenda rutin (config/kalender.php) ----------

    /** Semua agenda rutin, dikunci dengan slug nama (mis. 'libur-akhir-semester-1'). */
    public static function agendaRutin(): array
    {
        static $daftar = null;

        return $daftar ??= collect(config('kalender.agenda_rutin', []))
            ->flatMap(fn ($isi, $kelompok) => collect($isi)->map(fn ($a) => $a + [
                'kelompok'      => $kelompok,
                'berlaku_bebas' => false,
                'keterangan'    => null,
                'tanggal'       => null,
                'jam_masuk'     => null,
                'jam_pulang'    => null,
                'alias'         => [],
            ]))
            ->keyBy(fn ($a) => Str::slug($a['nama']))
            ->all();
    }

    /** Cari agenda rutin dari nama atau alias (huruf besar/kecil dan tanda baca diabaikan). */
    public static function cariAgenda(?string $nama): ?string
    {
        $dicari = self::bentukDasar($nama);
        if ($dicari === '') {
            return null;
        }

        foreach (self::agendaRutin() as $kunci => $agenda) {
            foreach ([$agenda['nama'], ...$agenda['alias']] as $sebutan) {
                if (self::bentukDasar($sebutan) === $dicari) {
                    return $kunci;
                }
            }
        }

        return null;
    }

    /** Timpa nama & kategori (dan berlaku untuk, jika dikunci atau diminta) dengan format baku agenda. */
    public static function terapkanAgenda(string $kunci, array $data, bool $isiBerlaku = false): array
    {
        $agenda = self::agendaRutin()[$kunci];
        $data['nama'] = $agenda['nama'];
        $data['kategori'] = $agenda['kategori'];

        if (! $agenda['berlaku_bebas'] || $isiBerlaku) {
            $data['berlaku_untuk'] = $agenda['berlaku_untuk'];
        }

        return $data;
    }

    private static function bentukDasar(?string $teks): string
    {
        return Str::of((string) $teks)->lower()->replace('&', ' dan ')->replaceMatches('/[^a-z0-9]+/', ' ')->squish()->value();
    }

    // ---------- Libur nasional & cuti bersama (config/libur_nasional.php) ----------

    /** Tanggal (Y-m-d) yang sudah tercatat sebagai Libur Nasional / Cuti Bersama di kalender. */
    public function tanggalLiburTercatat(): array
    {
        $tanggal = [];
        KalenderEvent::whereIn('kategori', ['Libur Nasional', 'Cuti Bersama'])
            ->get(['tanggal_mulai', 'tanggal_selesai'])
            ->each(function ($e) use (&$tanggal) {
                foreach (CarbonPeriod::create($e->tanggal_mulai, $e->tanggal_selesai) as $t) {
                    $tanggal[$t->toDateString()] = true;
                }
            });

        return $tanggal;
    }

    /** Daftar per tahun untuk pratinjau: sudah tercatat atau belum, jatuh di hari kerja atau tidak. */
    public function liburNasional(): array
    {
        $tercatat = $this->tanggalLiburTercatat();
        $hariKerja = $this->hariKerja();
        $hasil = [];

        foreach (config('libur_nasional', []) as $tahun => $isi) {
            $hasil[$tahun] = [
                'sumber' => $isi['sumber'] ?? '',
                'daftar' => collect($isi['daftar'] ?? [])->map(function ($baris, $i) use ($tercatat, $hariKerja) {
                    [$tanggal, $nama, $kategori] = $baris;
                    $carbon = Carbon::parse($tanggal);

                    return [
                        'indeks'    => $i,
                        'tanggal'   => $carbon,
                        'nama'      => $nama,
                        'kategori'  => $kategori,
                        'ada'       => isset($tercatat[$tanggal]),
                        'hariKerja' => in_array($carbon->dayOfWeekIso, $hariKerja, true),
                    ];
                })->all(),
            ];
        }

        return $hasil;
    }
}