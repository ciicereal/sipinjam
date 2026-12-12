<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Peralatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelasiMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private function kategori(): Kategori
    {
        return Kategori::create([
            'nama_kategori' => 'Alat Jaringan',
            'penanggung_jawab' => 'Lab. Jaringan Komputer',
            'lokasi_penyimpanan' => 'Lemari B2',
        ]);
    }

    public function test_admin_dapat_membuka_halaman_kategori(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);

        $this->actingAs($admin)
            ->get('/kategori')
            ->assertOk()
            ->assertSee('Kategori Alat');
    }

    public function test_petugas_ditolak_middleware_saat_membuka_kategori(): void
    {
        $petugas = User::factory()->create(['peran' => 'petugas']);

        $this->actingAs($petugas)
            ->get('/kategori')
            ->assertRedirect(route('beranda'))
            ->assertSessionHas('gagal');

        $this->actingAs($petugas)
            ->get('/kategori/create')
            ->assertRedirect(route('beranda'));
    }

    public function test_petugas_tetap_dapat_mengelola_peralatan(): void
    {
        $petugas = User::factory()->create(['peran' => 'petugas']);

        $this->actingAs($petugas)->get('/peralatan')->assertOk();
        $this->actingAs($petugas)->get('/peminjaman')->assertOk();
    }

    public function test_kategori_berisi_peralatan_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $kategori = $this->kategori();

        Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'JAR-01',
            'nama_alat' => 'Router Mikrotik',
            'jumlah_unit' => 3,
            'kondisi' => 'Baik',
        ]);

        $this->actingAs($admin)
            ->delete("/kategori/{$kategori->id}")
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('gagal');

        $this->assertDatabaseHas('kategori', ['id' => $kategori->id]);
    }

    public function test_peminjaman_melebihi_stok_ditolak(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $kategori = $this->kategori();
        $peralatan = Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'JAR-02',
            'nama_alat' => 'Switch Cisco',
            'jumlah_unit' => 2,
            'kondisi' => 'Baik',
        ]);

        $this->actingAs($admin)
            ->from('/peminjaman/create')
            ->post('/peminjaman', [
                'peralatan_id' => $peralatan->id,
                'nama_peminjam' => 'Dewi Lestari',
                'jumlah' => 5,
                'tanggal_pinjam' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(0, Peminjaman::count());
    }

    public function test_peminjaman_dikembalikan_mengisi_tanggal_kembali_otomatis(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $kategori = $this->kategori();
        $peralatan = Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'JAR-03',
            'nama_alat' => 'Kabel UTP',
            'jumlah_unit' => 5,
            'kondisi' => 'Baik',
        ]);

        $peminjaman = Peminjaman::create([
            'peralatan_id' => $peralatan->id,
            'user_id' => $admin->id,
            'nama_peminjam' => 'Andi Wijaya',
            'jumlah' => 2,
            'tanggal_pinjam' => now()->subDays(3)->toDateString(),
            'status' => 'Dipinjam',
        ]);

        $this->actingAs($admin)
            ->put("/peminjaman/{$peminjaman->id}", [
                'status' => 'Dikembalikan',
                'tanggal_kembali' => '',
                'keperluan' => 'Praktikum',
            ])
            ->assertRedirect(route('peminjaman.index'));

        $peminjaman->refresh();

        $this->assertSame('Dikembalikan', $peminjaman->status);
        $this->assertSame(now()->toDateString(), $peminjaman->tanggal_kembali->toDateString());
    }

    public function test_riwayat_aktivitas_tersimpan_di_session(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $kategori = $this->kategori();

        $this->actingAs($admin)
            ->post('/peralatan', [
                'kategori_id' => $kategori->id,
                'kode_alat' => 'JAR-04',
                'nama_alat' => 'Crimping Tool',
                'jumlah_unit' => 6,
                'kondisi' => 'Baik',
            ]);

        $riwayat = session('riwayat');

        $this->assertIsArray($riwayat);
        $this->assertSame('Tambah', $riwayat[0]['aksi']);
        $this->assertStringContainsString('Crimping Tool', $riwayat[0]['detail']);

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('Aktivitas Anda')
            ->assertSee('Crimping Tool');
    }
}
