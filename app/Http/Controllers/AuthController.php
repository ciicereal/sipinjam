<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ], [
            'email' => 'email',
            'password' => 'kata sandi',
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('ingat_saya'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.']);
        }

        $request->session()->regenerate();

        $pengguna = Auth::user();

        // Data session utama: identitas petugas yang sedang login.
        $request->session()->put('petugas', [
            'id' => $pengguna->id,
            'nama' => $pengguna->name,
            'peran' => $pengguna->peran,
            'login_pada' => now()->translatedFormat('d F Y H:i'),
        ]);

        // Riwayat aktivitas session dimulai dari nol untuk setiap sesi baru.
        $request->session()->put('riwayat', []);

        return redirect()
            ->intended(route('beranda'))
            ->with('sukses', 'Selamat datang, '.$pengguna->name.'. Anda berhasil masuk sebagai '.$pengguna->peran.'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('sukses', 'Anda telah keluar dari SIPINJAM. Sesi login sudah dihapus.');
    }
}
