// ---------- Pop up pemberitahuan notifikasi baru ----------
// Masukan dosen pembimbing 2 (27 Nov 2026).
// Diperiksa saat halaman dibuka dan setiap 30 detik selama tab terlihat.
// Pop up tidak menandai notifikasi sebagai dibaca; notifikasi tetap ada di lonceng.

const wadah = document.getElementById('wadah-pemberitahuan');

if (wadah) {
    const JEDA_PERIKSA = 30000; // 30 detik
    const LAMA_TAMPIL = 8000;   // pop up hilang sendiri setelah 8 detik
    const MAKS_KARTU = 3;

    const urlCek = wadah.dataset.url;
    const urlDaftar = wadah.dataset.daftar;
    const kunciWaktu = `notif-terakhir-${wadah.dataset.pengguna}`;
    const kunciId = `notif-tampil-${wadah.dataset.pengguna}`;

    // Warna ikon sama dengan halaman Notifikasi
    const warna = {
        pengajuan: 'bg-yellow-100 text-yellow-800',
        berhasil: 'bg-emerald-50 text-emerald-700',
        ditolak: 'bg-red-100 text-red-700',
        pengingat: 'bg-merah-muda text-merah',
        info: 'bg-blue-50 text-blue-800',
    };

    const ikonLonceng = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/></svg>';

    const baca = (kunci, bawaan) => {
        try { return JSON.parse(localStorage.getItem(kunci)) ?? bawaan; } catch { return bawaan; }
    };
    const simpan = (kunci, nilai) => {
        try { localStorage.setItem(kunci, JSON.stringify(nilai)); } catch { /* penyimpanan tidak tersedia */ }
    };

    const perbaruiLonceng = (jumlah) => {
        document.querySelectorAll('[data-jumlah-notif]').forEach((el) => {
            el.textContent = jumlah > 99 ? '99+' : String(jumlah);
            el.classList.toggle('hidden', jumlah === 0);
            el.classList.toggle('flex', jumlah > 0);
        });
    };

    const tampilkan = ({ judul, keterangan, url, jenis }) => {
        const kartu = document.createElement('div');
        kartu.setAttribute('role', 'status');
        kartu.className = 'pointer-events-auto flex w-full items-start gap-3 rounded-2xl border border-garis bg-white p-3 shadow-lg';

        const tautan = document.createElement('a');
        tautan.href = url;
        tautan.className = 'flex min-w-0 flex-1 items-start gap-3';

        const lambang = document.createElement('span');
        lambang.className = `flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ${warna[jenis] ?? warna.info}`;
        lambang.innerHTML = ikonLonceng;

        const teks = document.createElement('span');
        teks.className = 'min-w-0 leading-snug';
        const teksJudul = document.createElement('span');
        teksJudul.className = 'block font-bold text-gray-900';
        teksJudul.textContent = judul;
        teks.append(teksJudul);
        if (keterangan) {
            const teksKet = document.createElement('span');
            teksKet.className = 'mt-0.5 block line-clamp-2 text-sm text-gray-500';
            teksKet.textContent = keterangan;
            teks.append(teksKet);
        }
        tautan.append(lambang, teks);

        const tombolTutup = document.createElement('button');
        tombolTutup.type = 'button';
        tombolTutup.setAttribute('aria-label', 'Tutup pemberitahuan');
        tombolTutup.className = 'rounded-lg px-2 text-xl leading-none text-gray-400 hover:bg-krem hover:text-gray-700';
        tombolTutup.textContent = '×';

        kartu.append(tautan, tombolTutup);
        wadah.prepend(kartu);
        while (wadah.children.length > MAKS_KARTU) wadah.lastElementChild.remove();

        // Hilang sendiri; berhenti sementara saat kursor di atas kartu
        let pewaktu = setTimeout(() => kartu.remove(), LAMA_TAMPIL);
        kartu.addEventListener('pointerenter', () => clearTimeout(pewaktu));
        kartu.addEventListener('pointerleave', () => { pewaktu = setTimeout(() => kartu.remove(), LAMA_TAMPIL); });
        tombolTutup.addEventListener('click', () => { clearTimeout(pewaktu); kartu.remove(); });
    };

    let pewaktuPeriksa = null;
    let berhenti = false;

    const periksa = async () => {
        if (berhenti || document.hidden) return;

        const terakhir = baca(kunciWaktu, null);

        try {
            const respons = await fetch(`${urlCek}?setelah=${terakhir ?? 0}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                redirect: 'manual',
            });

            // Sesi berakhir atau tidak berhak: hentikan pemeriksaan
            if (respons.type === 'opaqueredirect' || !respons.ok) {
                berhenti = true;
                clearInterval(pewaktuPeriksa);
                return;
            }

            const data = await respons.json();
            perbaruiLonceng(data.belum_dibaca);

            const sudahTampil = baca(kunciId, []);

            if (terakhir === null) {
                // Pertama kali di peramban ini: cukup satu ringkasan
                if (data.belum_dibaca > 0) {
                    tampilkan({
                        judul: `Anda memiliki ${data.belum_dibaca} notifikasi belum dibaca`,
                        keterangan: 'Ketuk untuk membuka daftar notifikasi.',
                        url: urlDaftar,
                        jenis: 'info',
                    });
                }
                simpan(kunciId, data.baru.map((n) => n.id));
            } else {
                const baru = data.baru.filter((n) => !sudahTampil.includes(n.id));

                if (baru.length === 1) {
                    tampilkan(baru[0]);
                } else if (baru.length > 1) {
                    tampilkan({
                        judul: `Anda memiliki ${baru.length} notifikasi baru`,
                        keterangan: `Terbaru: ${baru[0].judul}`,
                        url: urlDaftar,
                        jenis: 'info',
                    });
                }
                simpan(kunciId, [...baru.map((n) => n.id), ...sudahTampil].slice(0, 30));
            }

            simpan(kunciWaktu, data.sekarang);
        } catch {
            // Jaringan terputus: coba lagi pada pemeriksaan berikutnya
        }
    };

    periksa(); // saat halaman dibuka
    pewaktuPeriksa = setInterval(periksa, JEDA_PERIKSA);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) periksa(); });
}