<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('notifikasi.index', [
            'judul'       => 'Notifikasi',
            'notifikasi'  => $user->notifications()->latest()->paginate(15),
            'belumDibaca' => $user->unreadNotifications()->count(),
        ]);
    }

    /** Klik notifikasi: tandai dibaca, lalu buka halaman terkait. */
    public function buka(Request $request, string $id)
    {
        $notifikasi = $request->user()->notifications()->findOrFail($id);
        $notifikasi->markAsRead();

        return redirect($notifikasi->data['url'] ?? route('dashboard'));
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }

    /**
     * Pemeriksaan berkala untuk pop up notifikasi (masukan dosen pembimbing 2).
     * ?setelah = waktu pemeriksaan terakhir (detik Unix, dari server). Tidak menandai dibaca.
     */
    public function cek(Request $request)
    {
        $user = $request->user();
        $setelah = (int) $request->query('setelah', 0);

        $baru = $user->unreadNotifications()
            ->when($setelah > 0, fn ($q) => $q->where('created_at', '>=', Carbon::createFromTimestamp($setelah)))
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($n) => [
                'id'         => $n->id,
                'judul'      => $n->data['judul'] ?? 'Notifikasi',
                'keterangan' => $n->data['keterangan'] ?? '',
                'jenis'      => $n->data['jenis'] ?? 'info',
                'url'        => route('notifikasi.buka', $n->id),
            ])
            ->values();

        return response()->json([
            'belum_dibaca' => $user->unreadNotifications()->count(),
            'baru'         => $baru,
            'sekarang'     => now()->timestamp,
        ]);
    }
}