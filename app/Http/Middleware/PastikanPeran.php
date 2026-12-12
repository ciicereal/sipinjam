<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pembatas akses berbasis peran (role).
 *
 * Peran dibaca dari data session "petugas" yang disimpan saat login,
 * sehingga session dan middleware benar-benar terintegrasi.
 */
class PastikanPeran
{
    public function handle(Request $request, Closure $next, string $peran = 'admin'): Response
    {
        $petugas = $request->session()->get('petugas');
        $peranAktif = $petugas['peran'] ?? $request->user()?->peran;

        if ($peranAktif !== $peran) {
            return redirect()
                ->route('beranda')
                ->with('gagal', 'Akses ditolak. Halaman tersebut hanya dapat dibuka oleh pengguna dengan peran "'.$peran.'".');
        }

        return $next($request);
    }
}
