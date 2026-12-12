<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    /**
     * Nama tabel tidak mengikuti bentuk jamak karena sudah disepakati
     * pada migration: kategori, peralatan, peminjaman.
     */
    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
        'penanggung_jawab',
        'lokasi_penyimpanan',
        'keterangan',
    ];

    /**
     * Relasi One-to-Many: satu kategori memiliki banyak peralatan.
     */
    public function peralatan(): HasMany
    {
        return $this->hasMany(Peralatan::class, 'kategori_id');
    }
}
