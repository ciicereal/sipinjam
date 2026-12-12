<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/peralatan')->assertRedirect(route('login'));
    }

    public function test_halaman_login_dapat_dibuka(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke akun Anda');
    }

    public function test_pengguna_berhasil_login_dan_data_session_tersimpan(): void
    {
        $pengguna = User::factory()->create(['peran' => 'admin']);

        $respons = $this->post('/login', [
            'email' => $pengguna->email,
            'password' => 'password',
        ]);

        $respons->assertRedirect(route('beranda'));
        $this->assertAuthenticatedAs($pengguna);
        $this->assertSame('admin', session('petugas.peran'));
        $this->assertSame($pengguna->name, session('petugas.nama'));
    }

    public function test_login_gagal_bila_kata_sandi_salah(): void
    {
        $pengguna = User::factory()->create();

        $this->from('/login')
            ->post('/login', [
                'email' => $pengguna->email,
                'password' => 'salah-total',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_menghapus_sesi_login(): void
    {
        $pengguna = User::factory()->create();

        $this->actingAs($pengguna)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
