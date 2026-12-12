<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Peralatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeralatanCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['peran' => 'admin']);
    }

    private function kategori(): Kategori
    {
        return Kategori::create([
            'nama_kategori' => 'Alat Ukur',
            'penanggung_jawab' => 'Lab. Elektronika Dasar',
            'lokasi_penyimpanan' => 'Lemari A1',
        ]);
    }

    public function test_daftar_peralatan_dapat_dibuka(): void
    {
        $this->actingAs($this->admin())
            ->get('/peralatan')
            ->assertOk()
            ->assertSee('Peralatan Laboratorium');
    }

    public function test_peralatan_baru_dapat_disimpan(): void
    {
        $kategori = $this->kategori();

        $this->actingAs($this->admin())
            ->post('/peralatan', [
                'kategori_id' => $kategori->id,
                'kode_alat' => 'ELK-01',
                'nama_alat' => 'Osiloskop Digital',
                'jumlah_unit' => 6,
                'kondisi' => 'Baik',
            ])
            ->assertRedirect(route('peralatan.index'));

        $this->assertDatabaseHas('peralatan', [
            'kode_alat' => 'ELK-01',
            'kategori_id' => $kategori->id,
        ]);
    }

    public function test_validasi_gagal_bila_data_tidak_lengkap(): void
    {
        $this->actingAs($this->admin())
            ->from('/peralatan/create')
            ->post('/peralatan', [])
            ->assertRedirect('/peralatan/create')
            ->assertSessionHasErrors(['kategori_id', 'kode_alat', 'nama_alat', 'jumlah_unit', 'kondisi']);
    }

    public function test_kode_alat_harus_unik(): void
    {
        $kategori = $this->kategori();
        $peralatan = Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'ELK-01',
            'nama_alat' => 'Osiloskop Digital',
            'jumlah_unit' => 6,
            'kondisi' => 'Baik',
        ]);

        $this->actingAs($this->admin())
            ->from('/peralatan/create')
            ->post('/peralatan', [
                'kategori_id' => $kategori->id,
                'kode_alat' => 'ELK-01',
                'nama_alat' => 'Multimeter',
                'jumlah_unit' => 2,
                'kondisi' => 'Baik',
            ])
            ->assertSessionHasErrors('kode_alat');

        $this->assertSame(1, Peralatan::count());
    }

    public function test_peralatan_dapat_diubah(): void
    {
        $kategori = $this->kategori();
        $peralatan = Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'ELK-02',
            'nama_alat' => 'Multimeter Digital',
            'jumlah_unit' => 4,
            'kondisi' => 'Baik',
        ]);

        $this->actingAs($this->admin())
            ->put("/peralatan/{$peralatan->id}", [
                'kategori_id' => $kategori->id,
                'kode_alat' => 'ELK-02',
                'nama_alat' => 'Multimeter Digital Baru',
                'jumlah_unit' => 8,
                'kondisi' => 'Rusak Ringan',
            ])
            ->assertRedirect(route('peralatan.index'));

        $this->assertDatabaseHas('peralatan', [
            'id' => $peralatan->id,
            'nama_alat' => 'Multimeter Digital Baru',
            'jumlah_unit' => 8,
            'kondisi' => 'Rusak Ringan',
        ]);
    }

    public function test_peralatan_dapat_dihapus(): void
    {
        $kategori = $this->kategori();
        $peralatan = Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'ELK-03',
            'nama_alat' => 'Function Generator',
            'jumlah_unit' => 2,
            'kondisi' => 'Baik',
        ]);

        $this->actingAs($this->admin())
            ->delete("/peralatan/{$peralatan->id}")
            ->assertRedirect(route('peralatan.index'));

        $this->assertDatabaseMissing('peralatan', ['id' => $peralatan->id]);
    }

    public function test_peralatan_berelasi_tidak_boleh_dihapus(): void
    {
        $kategori = $this->kategori();
        $peralatan = Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'ELK-04',
            'nama_alat' => 'Power Supply DC',
            'jumlah_unit' => 5,
            'kondisi' => 'Baik',
        ]);

        Peminjaman::create([
            'peralatan_id' => $peralatan->id,
            'user_id' => $this->admin()->id,
            'nama_peminjam' => 'Budi Santoso',
            'jumlah' => 1,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'Dipinjam',
        ]);

        $this->actingAs($this->admin())
            ->delete("/peralatan/{$peralatan->id}")
            ->assertRedirect(route('peralatan.index'))
            ->assertSessionHas('gagal');

        $this->assertDatabaseHas('peralatan', ['id' => $peralatan->id]);
    }

    public function test_relasi_kategori_dan_peminjaman_tampil_di_halaman_detail(): void
    {
        $kategori = $this->kategori();
        $peralatan = Peralatan::create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'ELK-05',
            'nama_alat' => 'Osiloskop Analog',
            'jumlah_unit' => 3,
            'kondisi' => 'Baik',
        ]);

        $peminjaman = Peminjaman::create([
            'peralatan_id' => $peralatan->id,
            'user_id' => $this->admin()->id,
            'nama_peminjam' => 'Siti Rahma',
            'jumlah' => 1,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'Dipinjam',
        ]);

        $this->assertTrue($peralatan->kategori->is($kategori));
        $this->assertTrue($peralatan->peminjaman->first()->is($peminjaman));
        $this->assertSame(2, $peralatan->stokTersedia());

        $this->actingAs($this->admin())
            ->get("/peralatan/{$peralatan->id}")
            ->assertOk()
            ->assertSee('Alat Ukur')
            ->assertSee('Siti Rahma')
            ->assertSee('Riwayat Peminjaman');
    }
}
