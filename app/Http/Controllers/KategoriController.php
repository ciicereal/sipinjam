<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CatatAktivitas;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    use CatatAktivitas;

    public function index(): View
    {
        return view('kategori.index', [
            'kategori' => Kategori::withCount('peralatan')
                ->orderBy('nama_kategori')
                ->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(
            $this->aturanValidasi(),
            $this->pesanValidasi(),
            $this->namaAtribut()
        );

        $kategori = Kategori::create($data);

        $this->catatAktivitas('Tambah', 'Menambahkan kategori '.$kategori->nama_kategori);

        return redirect()
            ->route('kategori.index')
            ->with('sukses', 'Kategori "'.$kategori->nama_kategori.'" berhasil ditambahkan.');
    }

    public function show(Kategori $kategori): View
    {
        $kategori->load([
            'peralatan' => fn ($query) => $query->withCount('peminjaman')->orderBy('nama_alat'),
        ]);

        return view('kategori.show', [
            'kategori' => $kategori,
        ]);
    }

    public function edit(Kategori $kategori): View
    {
        return view('kategori.edit', [
            'kategori' => $kategori,
        ]);
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $request->validate(
            $this->aturanValidasi($kategori->id),
            $this->pesanValidasi(),
            $this->namaAtribut()
        );

        $kategori->update($data);

        $this->catatAktivitas('Ubah', 'Memperbarui kategori '.$kategori->nama_kategori);

        return redirect()
            ->route('kategori.index')
            ->with('sukses', 'Kategori "'.$kategori->nama_kategori.'" berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->peralatan()->exists()) {
            return redirect()
                ->route('kategori.index')
                ->with('gagal', 'Kategori "'.$kategori->nama_kategori.'" masih dipakai oleh peralatan, jadi belum bisa dihapus.');
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        $this->catatAktivitas('Hapus', 'Menghapus kategori '.$nama);

        return redirect()
            ->route('kategori.index')
            ->with('sukses', 'Kategori "'.$nama.'" berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function aturanValidasi(?int $id = null): array
    {
        return [
            'nama_kategori' => [
                'required',
                'string',
                'min:3',
                'max:60',
                Rule::unique('kategori', 'nama_kategori')->ignore($id),
            ],
            'penanggung_jawab' => ['required', 'string', 'min:3', 'max:80'],
            'lokasi_penyimpanan' => ['required', 'string', 'min:3', 'max:80'],
            'keterangan' => ['nullable', 'string', 'max:255'],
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
            'unique' => 'Nama kategori tersebut sudah terdaftar.',
            'min' => 'Kolom :attribute minimal :min.',
            'max' => 'Kolom :attribute maksimal :max.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function namaAtribut(): array
    {
        return [
            'nama_kategori' => 'nama kategori',
            'penanggung_jawab' => 'penanggung jawab',
            'lokasi_penyimpanan' => 'lokasi penyimpanan',
            'keterangan' => 'keterangan',
        ];
    }
}
