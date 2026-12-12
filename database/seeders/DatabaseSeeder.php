<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Peralatan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data awal SIPINJAM.
     *
     * Semua proses memakai updateOrCreate supaya seeder aman dijalankan
     * berulang kali tanpa menggandakan data.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@sipinjam.test'],
            [
                'name' => 'Vallencia Febriana',
                'peran' => 'admin',
                'password' => 'password',
            ]
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@sipinjam.test'],
            [
                'name' => 'Rangga Pratama',
                'peran' => 'petugas',
                'password' => 'password',
            ]
        );

        $daftarKategori = [
            [
                'nama_kategori' => 'Alat Ukur',
                'penanggung_jawab' => 'Lab. Elektronika Dasar',
                'lokasi_penyimpanan' => 'Lemari A1 - Gedung TULT 03',
                'keterangan' => 'Alat ukur listrik untuk praktikum elektronika dan rangkaian.',
            ],
            [
                'nama_kategori' => 'Alat Jaringan',
                'penanggung_jawab' => 'Lab. Jaringan Komputer',
                'lokasi_penyimpanan' => 'Lemari B2 - Gedung TULT 04',
                'keterangan' => 'Perangkat jaringan untuk praktikum instalasi dan konfigurasi.',
            ],
            [
                'nama_kategori' => 'Perangkat Komputer',
                'penanggung_jawab' => 'Lab. Rekayasa Perangkat Lunak',
                'lokasi_penyimpanan' => 'Rak C1 - Gedung TULT 02',
                'keterangan' => 'Laptop dan perangkat pendukung kegiatan praktikum pemrograman.',
            ],
            [
                'nama_kategori' => 'Alat Keselamatan Kerja',
                'penanggung_jawab' => 'Lab. Terpadu',
                'lokasi_penyimpanan' => 'Lemari D3 - Gedung TULT 01',
                'keterangan' => 'Perlengkapan keselamatan wajib sebelum masuk area laboratorium.',
            ],
        ];

        $kategori = collect($daftarKategori)->mapWithKeys(function (array $data) {
            $model = Kategori::updateOrCreate(
                ['nama_kategori' => $data['nama_kategori']],
                $data
            );

            return [$model->nama_kategori => $model];
        });

        $daftarPeralatan = [
            ['kategori' => 'Alat Ukur', 'kode_alat' => 'ELK-01', 'nama_alat' => 'Osiloskop Digital', 'jumlah_unit' => 6, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Ukur', 'kode_alat' => 'ELK-02', 'nama_alat' => 'Multimeter Digital', 'jumlah_unit' => 10, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Ukur', 'kode_alat' => 'ELK-03', 'nama_alat' => 'Function Generator', 'jumlah_unit' => 4, 'kondisi' => 'Rusak Ringan'],
            ['kategori' => 'Alat Ukur', 'kode_alat' => 'ELK-04', 'nama_alat' => 'Power Supply DC', 'jumlah_unit' => 8, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Jaringan', 'kode_alat' => 'JAR-01', 'nama_alat' => 'Router Mikrotik RB951', 'jumlah_unit' => 5, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Jaringan', 'kode_alat' => 'JAR-02', 'nama_alat' => 'Switch Cisco 24 Port', 'jumlah_unit' => 3, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Jaringan', 'kode_alat' => 'JAR-03', 'nama_alat' => 'Kabel UTP Cat6 (roll)', 'jumlah_unit' => 12, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Jaringan', 'kode_alat' => 'JAR-04', 'nama_alat' => 'Crimping Tool', 'jumlah_unit' => 6, 'kondisi' => 'Rusak Ringan'],
            ['kategori' => 'Perangkat Komputer', 'kode_alat' => 'KOM-01', 'nama_alat' => 'Laptop Praktikum', 'jumlah_unit' => 15, 'kondisi' => 'Baik'],
            ['kategori' => 'Perangkat Komputer', 'kode_alat' => 'KOM-02', 'nama_alat' => 'Proyektor Mini', 'jumlah_unit' => 2, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Keselamatan Kerja', 'kode_alat' => 'K3-01', 'nama_alat' => 'Sarung Tangan Anti Statis', 'jumlah_unit' => 20, 'kondisi' => 'Baik'],
            ['kategori' => 'Alat Keselamatan Kerja', 'kode_alat' => 'K3-02', 'nama_alat' => 'Kacamata Safety', 'jumlah_unit' => 10, 'kondisi' => 'Rusak Berat'],
        ];

        $peralatan = collect($daftarPeralatan)->mapWithKeys(function (array $data) use ($kategori) {
            $model = Peralatan::updateOrCreate(
                ['kode_alat' => $data['kode_alat']],
                [
                    'kategori_id' => $kategori[$data['kategori']]->id,
                    'nama_alat' => $data['nama_alat'],
                    'jumlah_unit' => $data['jumlah_unit'],
                    'kondisi' => $data['kondisi'],
                ]
            );

            return [$model->kode_alat => $model];
        });

        $daftarPeminjaman = [
            ['peralatan' => 'ELK-01', 'nama_peminjam' => 'Budi Santoso', 'jumlah' => 2, 'pinjam' => 5, 'kembali' => null, 'status' => 'Dipinjam', 'keperluan' => 'Praktikum Elektronika Dasar modul 3', 'user' => $petugas],
            ['peralatan' => 'JAR-01', 'nama_peminjam' => 'Siti Rahma', 'jumlah' => 2, 'pinjam' => 4, 'kembali' => null, 'status' => 'Dipinjam', 'keperluan' => 'Tugas besar Jaringan Komputer', 'user' => $petugas],
            ['peralatan' => 'KOM-01', 'nama_peminjam' => 'Andi Wijaya', 'jumlah' => 5, 'pinjam' => 12, 'kembali' => 9, 'status' => 'Dikembalikan', 'keperluan' => 'Workshop pemrograman web', 'user' => $admin],
            ['peralatan' => 'ELK-02', 'nama_peminjam' => 'Dewi Lestari', 'jumlah' => 4, 'pinjam' => 3, 'kembali' => null, 'status' => 'Dipinjam', 'keperluan' => 'Pengukuran rangkaian praktikum', 'user' => $admin],
            ['peralatan' => 'K3-01', 'nama_peminjam' => 'Fajar Nugroho', 'jumlah' => 6, 'pinjam' => 15, 'kembali' => 13, 'status' => 'Dikembalikan', 'keperluan' => 'Asisten laboratorium menjaga praktikum', 'user' => $petugas],
            ['peralatan' => 'KOM-02', 'nama_peminjam' => 'Rina Kartika', 'jumlah' => 1, 'pinjam' => 2, 'kembali' => null, 'status' => 'Dipinjam', 'keperluan' => 'Presentasi tugas mata kuliah PW', 'user' => $admin],
        ];

        foreach ($daftarPeminjaman as $data) {
            Peminjaman::updateOrCreate(
                [
                    'peralatan_id' => $peralatan[$data['peralatan']]->id,
                    'nama_peminjam' => $data['nama_peminjam'],
                ],
                [
                    'user_id' => $data['user']->id,
                    'jumlah' => $data['jumlah'],
                    'tanggal_pinjam' => now()->subDays($data['pinjam'])->startOfDay(),
                    'tanggal_kembali' => $data['kembali'] ? now()->subDays($data['kembali'])->startOfDay() : null,
                    'status' => $data['status'],
                    'keperluan' => $data['keperluan'],
                ]
            );
        }
    }
}
