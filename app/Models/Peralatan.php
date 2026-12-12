<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peralatan extends Model
{
    use HasFactory;

    protected $table = 'peralatan';

    protected $fillable = [
        'kategori_id',
        'kode_alat',
        'nama_alat',
        'jumlah_unit',
        'kondisi',
    ];

    protected $casts = [
        'jumlah_unit' => 'integer',
    ];

    /**
     * Daftar kondisi yang dipakai bersama oleh validasi dan form.
     *
     * @return array<int, string>
     */
    public static function daftarKondisi(): array
    {
        return ['Baik', 'Rusak Ringan', 'Rusak Berat'];
    }

    /**
     * Relasi Many-to-One: setiap peralatan dimiliki oleh satu kategori.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi One-to-Many: satu peralatan memiliki banyak riwayat peminjaman.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'peralatan_id');
    }

    /**
     * Total unit yang sedang dipinjam (status masih "Dipinjam").
     */
    public function jumlahDipinjam(): int
    {
        return (int) $this->peminjaman()
            ->where('status', 'Dipinjam')
            ->sum('jumlah');
    }

    /**
     * Sisa unit yang bisa dipinjam saat ini.
     */
    public function stokTersedia(): int
    {
        return max($this->jumlah_unit - $this->jumlahDipinjam(), 0);
    }

    /**
     * Kelas CSS badge untuk kondisi peralatan.
     */
    public function kelasKondisi(): string
    {
        return match ($this->kondisi) {
            'Baik' => 'badge-success',
            'Rusak Ringan' => 'badge-warn',
            default => 'badge-danger',
        };
    }

    /**
     * Filter daftar peralatan berdasarkan kata kunci dan kategori.
     */
    public function scopeFilter(Builder $query, ?string $cari, ?int $kategoriId): Builder
    {
        return $query
            ->when($cari, function (Builder $q) use ($cari) {
                $q->where(function (Builder $sub) use ($cari) {
                    $sub->where('nama_alat', 'like', "%{$cari}%")
                        ->orWhere('kode_alat', 'like', "%{$cari}%");
                });
            })
            ->when($kategoriId, fn (Builder $q) => $q->where('kategori_id', $kategoriId));
    }
}
