// ---------- Tooltip keterangan (data-keterangan) ----------
// Masukan dosen pembimbing 2 (27 Nov 2026): arti singkatan judul kolom rekap.
// Muncul saat kursor diarahkan, saat difokus dengan Tab, atau saat diketuk di layar sentuh.

const daftar = document.querySelectorAll('[data-keterangan]');

if (daftar.length) {
    const kotak = document.createElement('div');
    kotak.id = 'tooltip-keterangan';
    kotak.className = 'tooltip-keterangan';
    kotak.setAttribute('role', 'tooltip');
    kotak.hidden = true;
    document.body.appendChild(kotak);

    let aktif = null;
    let lewatSentuh = false;

    const posisikan = (el) => {
        const r = el.getBoundingClientRect();
        const k = kotak.getBoundingClientRect();
        const jarak = 8;

        let kiri = r.left + r.width / 2 - k.width / 2;
        kiri = Math.max(8, Math.min(kiri, window.innerWidth - k.width - 8));

        // Di bawah judul kolom; pindah ke atas bila tidak cukup ruang
        let atas = r.bottom + jarak;
        if (atas + k.height > window.innerHeight - 8) atas = r.top - k.height - jarak;

        kotak.style.left = `${kiri}px`;
        kotak.style.top = `${Math.max(8, atas)}px`;
    };

    const tampilkan = (el) => {
        aktif?.removeAttribute('aria-describedby');
        aktif = el;
        kotak.textContent = el.dataset.keterangan;
        kotak.hidden = false;
        el.setAttribute('aria-describedby', kotak.id);
        posisikan(el);
    };

    const sembunyikan = () => {
        if (!aktif) return;
        aktif.removeAttribute('aria-describedby');
        aktif = null;
        kotak.hidden = true;
    };

    daftar.forEach((el) => {
        // Mouse: tampil saat diarahkan, hilang saat kursor keluar
        el.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') tampilkan(el); });
        el.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') sembunyikan(); });

        // Catat apakah interaksi berasal dari sentuhan
        el.addEventListener('pointerdown', (e) => { lewatSentuh = e.pointerType !== 'mouse'; });

        // Keyboard (Tab): tampil saat fokus
        el.addEventListener('focus', () => { if (!lewatSentuh) tampilkan(el); });
        el.addEventListener('blur', sembunyikan);
        el.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') sembunyikan();
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); aktif === el ? sembunyikan() : tampilkan(el); }
        });

        // Sentuhan: ketuk untuk tampil, ketuk lagi untuk menutup
        el.addEventListener('click', () => {
            if (!lewatSentuh) return;
            aktif === el ? sembunyikan() : tampilkan(el);
            lewatSentuh = false;
        });
    });

    // Ketuk/klik di luar judul kolom, gulir, atau ubah ukuran layar -> tutup
    document.addEventListener('click', (e) => { if (!e.target.closest('[data-keterangan]')) sembunyikan(); });
    document.addEventListener('scroll', sembunyikan, true);
    window.addEventListener('resize', sembunyikan);
}