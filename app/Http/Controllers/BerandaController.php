<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Peralatan;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $peminjamanAktif = Peminjaman::with('peralatan')
            ->where('status', 'Dipinjam')
            ->get();

        $ringkasan = [
            'kategori' => Kategori::count(),
            'peralatan' => Peralatan::count(),
            'unit' => (int) Peralatan::sum('jumlah_unit'),
            'dipinjam' => (int) $peminjamanAktif->sum('jumlah'),
        ];

        $peralatanMenipis = Peralatan::with('kategori')
            ->orderBy('nama_alat')
            ->get()
            ->filter(fn (Peralatan $alat) => $alat->stokTersedia() <= 1)
            ->take(4);

        return view('beranda', [
            'ringkasan' => $ringkasan,
            'peminjamanTerbaru' => Peminjaman::with(['peralatan', 'user'])
                ->latest('tanggal_pinjam')
                ->latest('id')
                ->take(5)
                ->get(),
            'peralatanMenipis' => $peralatanMenipis,
            'riwayat' => session('riwayat', []),
            'petugas' => session('petugas'),
        ]);
    }
}
