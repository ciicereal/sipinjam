<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CatatAktivitas;
use App\Models\Peminjaman;
use App\Models\Peralatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    use CatatAktivitas;

    public function index(Request $request): View
    {
        $status = $request->input('status');

        return view('peminjaman.index', [
            'peminjaman' => Peminjaman::with(['peralatan.kategori', 'user'])
                ->filter($status)
                ->latest('tanggal_pinjam')
                ->latest('id')
                ->paginate(8)
                ->withQueryString(),
            'status' => $status,
            'jumlahAktif' => Peminjaman::where('status', 'Dipinjam')->count(),
            'jumlahSelesai' => Peminjaman::where('status', 'Dikembalikan')->count(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('peminjaman.create', [
            'daftarPeralatan' => Peralatan::with('kategori')->orderBy('nama_alat')->get(),
            'peralatanTerpilih' => $request->integer('peralatan') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(
            $this->aturanValidasi(),
            $this->pesanValidasi(),
            $this->namaAtribut()
        );

        $peralatan = Peralatan::findOrFail($data['peralatan_id']);
        $tersedia = $peralatan->stokTersedia();

        if ($data['jumlah'] > $tersedia) {
            throw ValidationException::withMessages([
                'jumlah' => 'Stok "'.$peralatan->nama_alat.'" yang tersedia hanya '.$tersedia.' unit. Silakan kurangi jumlah pinjam.',
            ]);
        }

        $peminjaman = Peminjaman::create([
            'peralatan_id' => $peralatan->id,
            'user_id' => Auth::id(),
            'nama_peminjam' => $data['nama_peminjam'],
            'jumlah' => $data['jumlah'],
            'tanggal_pinjam' => $data['tanggal_pinjam'],
            'status' => 'Dipinjam',
            'keperluan' => $data['keperluan'] ?? null,
        ]);

        $this->catatAktivitas(
            'Pinjam',
            $peminjaman->nama_peminjam.' meminjam '.$peminjaman->jumlah.' unit '.$peralatan->nama_alat
        );

        return redirect()
            ->route('peminjaman.index')
            ->with('sukses', 'Peminjaman '.$peralatan->nama_alat.' oleh '.$peminjaman->nama_peminjam.' berhasil dicatat.');
    }

    public function edit(Peminjaman $peminjaman): View
    {
        $peminjaman->load(['peralatan.kategori', 'user']);

        return view('peminjaman.edit', [
            'peminjaman' => $peminjaman,
        ]);
    }

    public function update(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Peminjaman::daftarStatus())],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:'.$peminjaman->tanggal_pinjam->toDateString()],
            'keperluan' => ['nullable', 'string', 'max:120'],
        ], [
            'status.required' => 'Status peminjaman wajib dipilih.',
            'status.in' => 'Status peminjaman tidak dikenal.',
            'tanggal_kembali.date' => 'Tanggal kembali harus berupa tanggal yang valid.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.',
            'keperluan.max' => 'Keperluan maksimal 120 karakter.',
        ], [
            'status' => 'status',
            'tanggal_kembali' => 'tanggal kembali',
            'keperluan' => 'keperluan',
        ]);

        if ($data['status'] === 'Dikembalikan' && empty($data['tanggal_kembali'])) {
            $data['tanggal_kembali'] = now()->toDateString();
        }

        if ($data['status'] === 'Dipinjam') {
            $data['tanggal_kembali'] = null;
        }

        $peminjaman->update($data);

        $this->catatAktivitas(
            'Ubah',
            'Memperbarui peminjaman #'.$peminjaman->id.' menjadi status '.$peminjaman->status
        );

        return redirect()
            ->route('peminjaman.index')
            ->with('sukses', 'Peminjaman #'.$peminjaman->id.' berhasil diperbarui dengan status '.$peminjaman->status.'.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        $nomor = $peminjaman->id;
        $peminjaman->delete();

        $this->catatAktivitas('Hapus', 'Menghapus transaksi peminjaman #'.$nomor);

        return redirect()
            ->route('peminjaman.index')
            ->with('sukses', 'Transaksi peminjaman #'.$nomor.' berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function aturanValidasi(): array
    {
        return [
            'peralatan_id' => ['required', 'integer', 'exists:peralatan,id'],
            'nama_peminjam' => ['required', 'string', 'min:3', 'max:80'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
            'tanggal_pinjam' => ['required', 'date', 'before_or_equal:today'],
            'keperluan' => ['nullable', 'string', 'max:120'],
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
            'exists' => 'Peralatan yang dipilih tidak tersedia.',
            'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
            'before_or_equal' => 'Tanggal pinjam tidak boleh melewati hari ini.',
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
            'peralatan_id' => 'peralatan',
            'nama_peminjam' => 'nama peminjam',
            'jumlah' => 'jumlah pinjam',
            'tanggal_pinjam' => 'tanggal pinjam',
            'keperluan' => 'keperluan',
        ];
    }
}
