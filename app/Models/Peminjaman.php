<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'peralatan_id',
        'user_id',
        'nama_peminjam',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'keperluan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'jumlah' => 'integer',
    ];

    /**
     * @return array<int, string>
     */
    public static function daftarStatus(): array
    {
        return ['Dipinjam', 'Dikembalikan'];
    }

    /**
     * Relasi Many-to-One ke tabel peralatan.
     */
    public function peralatan(): BelongsTo
    {
        return $this->belongsTo(Peralatan::class, 'peralatan_id');
    }

    /**
     * Relasi Many-to-One ke tabel users (petugas yang mencatat).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sedangDipinjam(): bool
    {
        return $this->status === 'Dipinjam';
    }

    /**
     * Kelas CSS badge untuk status peminjaman.
     */
    public function kelasStatus(): string
    {
        return $this->sedangDipinjam() ? 'badge-warn' : 'badge-success';
    }

    /**
     * Filter daftar peminjaman berdasarkan status.
     */
    public function scopeFilter(Builder $query, ?string $status): Builder
    {
        return $query->when(
            in_array($status, self::daftarStatus(), true),
            fn (Builder $q) => $q->where('status', $status)
        );
    }
}
