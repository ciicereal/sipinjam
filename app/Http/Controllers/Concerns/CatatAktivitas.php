<?php

namespace App\Http\Controllers\Concerns;

/**
 * Pencatat aktivitas pengguna ke dalam session.
 *
 * Setiap aksi CRUD menambah satu baris riwayat pada session "riwayat",
 * lalu riwayat tersebut ditampilkan pada halaman Beranda.
 */
trait CatatAktivitas
{
    protected function catatAktivitas(string $aksi, string $detail): void
    {
        $riwayat = session()->get('riwayat', []);

        array_unshift($riwayat, [
            'waktu' => now()->format('H:i'),
            'aksi' => $aksi,
            'detail' => $detail,
        ]);

        session()->put('riwayat', array_slice($riwayat, 0, 6));
    }
}
