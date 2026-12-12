<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CatatAktivitas;
use App\Models\Kategori;
use App\Models\Peralatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PeralatanController extends Controller
{
    use CatatAktivitas;

    public function index(Request $request): View
    {
        $cari = trim((string) $request->input('cari')) ?: null;
        $kategoriId = $request->integer('kategori') ?: null;

        return view('peralatan.index', [
            'peralatan' => Peralatan::with('kategori')
                ->withCount('peminjaman')
                ->filter($cari, $kategoriId)
                ->orderBy('nama_alat')
                ->paginate(8)
                ->withQueryString(),
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
            'cari' => $cari,
            'kategoriId' => $kategoriId,
        ]);
    }

    public function create(): View
    {
        return view('peralatan.create', [
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
            'kategoriTerakhir' => session('kategori_terakhir'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(
            $this->aturanValidasi(),
            $this->pesanValidasi(),
            $this->namaAtribut()
        );

        $peralatan = Peralatan::create($data);

        // Session menyimpan kategori terakhir yang dipilih agar form berikutnya praktis.
        $request->session()->put('kategori_terakhir', $peralatan->kategori_id);

        $this->catatAktivitas('Tambah', 'Menambahkan peralatan '.$peralatan->nama_alat.' ('.$peralatan->kode_alat.')');

        return redirect()
            ->route('peralatan.index')
            ->with('sukses', 'Peralatan "'.$peralatan->nama_alat.'" berhasil ditambahkan.');
    }

    public function show(Peralatan $peralatan): View
    {
        $peralatan->load([
            'kategori',
            'peminjaman' => fn ($query) => $query->with('user')->latest('tanggal_pinjam'),
        ]);

        return view('peralatan.show', [
            'peralatan' => $peralatan,
        ]);
    }

    public function edit(Peralatan $peralatan): View
    {
        return view('peralatan.edit', [
            'peralatan' => $peralatan,
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Peralatan $peralatan): RedirectResponse
    {
        $data = $request->validate(
            $this->aturanValidasi($peralatan->id),
            $this->pesanValidasi(),
            $this->namaAtribut()
        );

        $peralatan->update($data);

        $this->catatAktivitas('Ubah', 'Memperbarui data peralatan '.$peralatan->nama_alat);

        return redirect()
            ->route('peralatan.index')
            ->with('sukses', 'Data peralatan "'.$peralatan->nama_alat.'" berhasil diperbarui.');
    }

    public function destroy(Peralatan $peralatan): RedirectResponse
    {
        if ($peralatan->peminjaman()->exists()) {
            return redirect()
                ->route('peralatan.index')
                ->with('gagal', 'Peralatan "'.$peralatan->nama_alat.'" tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
        }

        $nama = $peralatan->nama_alat;
        $peralatan->delete();

        $this->catatAktivitas('Hapus', 'Menghapus peralatan '.$nama);

        return redirect()
            ->route('peralatan.index')
            ->with('sukses', 'Peralatan "'.$nama.'" berhasil dihapus.');
    }

    /**
     * Aturan validasi dipakai bersama oleh form tambah dan form edit.
     *
     * @return array<string, array<int, mixed>>
     */
    private function aturanValidasi(?int $id = null): array
    {
        return [
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'kode_alat' => [
                'required',
                'string',
                'max:20',
                Rule::unique('peralatan', 'kode_alat')->ignore($id),
            ],
            'nama_alat' => ['required', 'string', 'min:3', 'max:100'],
            'jumlah_unit' => ['required', 'integer', 'min:1', 'max:500'],
            'kondisi' => ['required', Rule::in(Peralatan::daftarKondisi())],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function pesanValidasi(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'integer' => 'Kolom :attribute harus berupa angka bulat.',
            'exists' => 'Kategori yang Anda pilih tidak tersedia.',
            'unique' => 'Kolom :attribute sudah digunakan oleh peralatan lain.',
            'min' => 'Kolom :attribute minimal :min.',
            'max' => 'Kolom :attribute maksimal :max.',
            'in' => 'Pilihan :attribute tidak sesuai daftar yang tersedia.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function namaAtribut(): array
    {
        return [
            'kategori_id' => 'kategori',
            'kode_alat' => 'kode alat',
            'nama_alat' => 'nama alat',
            'jumlah_unit' => 'jumlah unit',
            'kondisi' => 'kondisi',
        ];
    }
}
