# SIPINJAM — Sistem Peminjaman Alat Laboratorium

Aplikasi web berbasis **Laravel 13 + MySQL** untuk mengelola data peralatan laboratorium
beserta transaksi peminjaman. Dibuat untuk Tugas Praktikum Pemrograman Web (TRW13) dengan
integrasi **CRUD + Session + Middleware + Relasi Model (One-to-Many)** dalam satu alur aplikasi.

- Nama: Vallencia Febriana
- NIM: 103062400108

---

## 1. Studi Kasus

Laboratorium memiliki banyak alat yang dikelompokkan per kategori (alat ukur, alat jaringan,
perangkat komputer, alat keselamatan kerja). Setiap peminjaman dicatat oleh petugas sehingga
stok alat dapat dipantau: berapa unit terdaftar, berapa yang sedang dipinjam, dan berapa yang
masih tersedia.

## 2. Fitur

| Fitur | Keterangan |
|---|---|
| Login / Logout | Autentikasi berbasis session (`Auth::attempt`, `session()->regenerate()`, `invalidate()`) |
| Beranda | Ringkasan jumlah kategori, peralatan, unit, unit dipinjam, peminjaman terbaru, stok menipis, dan riwayat aktivitas session |
| CRUD Peralatan | Tambah, lihat, ubah, hapus peralatan (data utama) + pencarian & filter kategori |
| CRUD Kategori | Dikelola **khusus admin** (dijaga middleware), menampilkan jumlah peralatan per kategori |
| CRUD Peminjaman | Catat peminjaman, ubah status pengembalian, hapus transaksi, filter status |
| Relasi One-to-Many | `Kategori hasMany Peralatan`, `Peralatan belongsTo Kategori`, `Peralatan hasMany Peminjaman`, `Peminjaman belongsTo Peralatan`, `User hasMany Peminjaman` |
| Validasi | Aturan validasi dipakai bersama oleh form tambah dan edit, pesan error ditampilkan per kolom dan sebagai ringkasan |
| Session | Identitas petugas (`petugas`), riwayat aktivitas CRUD (`riwayat`), kategori terakhir yang dipilih (`kategori_terakhir`), flash message, dan sesi login `Auth` |
| Middleware | `peran:admin` (`App\Http\Middleware\PastikanPeran`) membatasi seluruh rute kategori untuk selain admin |

## 3. Struktur Database

### Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint unsigned, PK | |
| name | varchar(255) | nama petugas |
| email | varchar(255), unique | dipakai untuk login |
| peran | enum('admin','petugas') | dasar pembatasan middleware |
| password | varchar(255) | hash bcrypt |
| remember_token, timestamps | | bawaan Laravel |

### Tabel `kategori` (sisi **one**)

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint unsigned, PK | |
| nama_kategori | varchar(255), unique | contoh: Alat Ukur |
| penanggung_jawab | varchar(255) | laboratorium pengampu |
| lokasi_penyimpanan | varchar(255) | lemari/rak penyimpanan |
| keterangan | text, nullable | deskripsi kategori |
| timestamps | | |

### Tabel `peralatan` (sisi **many** dari kategori)

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint unsigned, PK | |
| kategori_id | FK → kategori.id | relasi `belongsTo` |
| kode_alat | varchar(255), unique | contoh: ELK-01 |
| nama_alat | varchar(255) | contoh: Osiloskop Digital |
| jumlah_unit | int unsigned | jumlah unit fisik |
| kondisi | enum('Baik','Rusak Ringan','Rusak Berat') | |
| timestamps | | |

### Tabel `peminjaman` (sisi **many** dari peralatan dan users)

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint unsigned, PK | |
| peralatan_id | FK → peralatan.id | relasi `belongsTo` |
| user_id | FK → users.id | petugas pencatat |
| nama_peminjam | varchar(255) | nama mahasiswa/peminjam |
| jumlah | int unsigned | jumlah unit yang dipinjam |
| tanggal_pinjam | date | |
| tanggal_kembali | date, nullable | terisi saat status Dikembalikan |
| status | enum('Dipinjam','Dikembalikan') | |
| keperluan | varchar(255), nullable | |
| timestamps | | |

### Relasi Eloquent

```php
// App\Models\Kategori
public function peralatan(): HasMany
{
    return $this->hasMany(Peralatan::class, 'kategori_id');
}

// App\Models\Peralatan
public function kategori(): BelongsTo
{
    return $this->belongsTo(Kategori::class, 'kategori_id');
}

public function peminjaman(): HasMany
{
    return $this->hasMany(Peminjaman::class, 'peralatan_id');
}

// App\Models\Peminjaman
public function peralatan(): BelongsTo { /* ... */ }
public function user(): BelongsTo { /* ... */ }
```

## 4. Akun Demo

| Peran | Email | Kata sandi | Hak akses |
|---|---|---|---|
| Admin | admin@sipinjam.test | password | semua menu, termasuk CRUD kategori |
| Petugas | petugas@sipinjam.test | password | beranda, peralatan, peminjaman (menu kategori ditolak middleware) |

Data awal lain: 4 kategori, 12 peralatan, 6 transaksi peminjaman.

## 5. Kebutuhan Sistem

- PHP >= 8.3 dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`
- Composer 2
- MySQL 8 (Laragon/XAMPP)
- Tanpa Node.js/npm: CSS ditulis manual di `public/css/app.css`, tidak ada proses build

## 6. Cara Menjalankan

```bash
# 1. Install dependency
composer install

# 2. Siapkan environment
copy .env.example .env          # Windows
# cp .env.example .env          # Linux/macOS
php artisan key:generate

# 3. Buat database
mysql -u root -e "CREATE DATABASE db_sipinjam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Migrasi + data awal
php artisan migrate --seed

# 5. Jalankan
php artisan serve
```

Buka `http://127.0.0.1:8000`, login dengan akun demo di atas.

### Alternatif: import file SQL

Jika tidak ingin menjalankan seeder:

```bash
mysql -u root -e "CREATE DATABASE db_sipinjam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root db_sipinjam < database/db_sipinjam.sql
```

## 7. Daftar Rute

| Method | URL | Nama | Middleware |
|---|---|---|---|
| GET | /login | login | guest |
| POST | /login | login.store | guest |
| POST | /logout | logout | auth |
| GET | / | beranda | auth |
| GET | /peralatan | peralatan.index | auth |
| GET | /peralatan/create | peralatan.create | auth |
| POST | /peralatan | peralatan.store | auth |
| GET | /peralatan/{id} | peralatan.show | auth |
| GET | /peralatan/{id}/edit | peralatan.edit | auth |
| PUT | /peralatan/{id} | peralatan.update | auth |
| DELETE | /peralatan/{id} | peralatan.destroy | auth |
| GET | /peminjaman | peminjaman.index | auth |
| GET | /peminjaman/create | peminjaman.create | auth |
| POST | /peminjaman | peminjaman.store | auth |
| GET | /peminjaman/{id}/edit | peminjaman.edit | auth |
| PUT | /peminjaman/{id} | peminjaman.update | auth |
| DELETE | /peminjaman/{id} | peminjaman.destroy | auth |
| GET | /kategori | kategori.index | auth + peran:admin |
| GET | /kategori/create | kategori.create | auth + peran:admin |
| POST | /kategori | kategori.store | auth + peran:admin |
| GET | /kategori/{id} | kategori.show | auth + peran:admin |
| GET | /kategori/{id}/edit | kategori.edit | auth + peran:admin |
| PUT | /kategori/{id} | kategori.update | auth + peran:admin |
| DELETE | /kategori/{id} | kategori.destroy | auth + peran:admin |

## 8. Berkas Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php          # login & logout (session)
│   │   ├── BerandaController.php       # ringkasan + data relasi
│   │   ├── KategoriController.php      # CRUD kategori
│   │   ├── PeminjamanController.php    # CRUD peminjaman + validasi stok
│   │   ├── PeralatanController.php     # CRUD peralatan (data utama)
│   │   └── Concerns/CatatAktivitas.php # pencatat riwayat ke session
│   └── Middleware/PastikanPeran.php    # middleware peran:admin
├── Models/
│   ├── Kategori.php                    # hasMany peralatan
│   ├── Peminjaman.php                  # belongsTo peralatan & user
│   ├── Peralatan.php                   # belongsTo kategori, hasMany peminjaman
│   └── User.php                        # hasMany peminjaman
database/
├── migrations/                         # 3 tabel utama + tabel bawaan Laravel
├── seeders/DatabaseSeeder.php          # data awal (idempoten)
└── db_sipinjam.sql                     # dump SQL siap import
resources/views/
├── layouts/app.blade.php               # @yield('title'), @yield('content')
├── auth/login.blade.php
├── beranda.blade.php
├── peralatan/{index,create,edit,show,_form}.blade.php
├── kategori/{index,create,edit,show,_form}.blade.php
├── peminjaman/{index,create,edit}.blade.php
└── partials/{flash,errors,pagination}.blade.php
public/css/app.css                      # seluruh gaya antarmuka (tanpa build step)
routes/web.php                          # definisi rute + middleware
```

## 9. Bukti Pemenuhan Ketentuan Tugas

| Ketentuan | Implementasi |
|---|---|
| Laravel | Laravel Framework 13.46 |
| Minimal 2 entitas berelasi | `kategori`, `peralatan`, `peminjaman`, `users` (4 tabel) |
| Relasi One-to-Many | `Kategori hasMany Peralatan`, `Peralatan hasMany Peminjaman` |
| `hasMany()` & `belongsTo()` | Lihat `app/Models/Kategori.php`, `Peralatan.php`, `Peminjaman.php` |
| Minimal 1 CRUD | CRUD peralatan, kategori, dan peminjaman |
| Login/authentication | `AuthController` + `auth` middleware + tabel `users` |
| Session | Data `petugas`, `riwayat`, `kategori_terakhir`, flash message, sesi `Auth` |
| Middleware | `peran:admin` pada seluruh rute kategori, diterapkan di `routes/web.php` |
| Alur utuh | Login → Beranda → CRUD → data relasi (kategori/peralatan/riwayat) → Logout |
| Data minimal | 4 kategori, 12 peralatan, 6 peminjaman (seeder + dump SQL) |

## 10. Alur Demonstrasi

1. Buka aplikasi → diarahkan ke halaman login.
2. Login sebagai **admin** → Beranda menampilkan ringkasan dan sapaan dari data session.
3. Menu **Peralatan** → tambah peralatan baru, coba simpan form kosong untuk melihat pesan validasi.
4. Buka detail peralatan → lihat relasi kategori (`belongsTo`) dan riwayat peminjaman (`hasMany`).
5. Menu **Peminjaman** → catat peminjaman, lalu ubah status menjadi Dikembalikan.
6. Kembali ke Beranda → panel **Aktivitas Anda (Session)** menampilkan riwayat aksi yang baru dilakukan.
7. Logout → login sebagai **petugas** → menu **Kategori** tidak muncul dan akses langsung `/kategori`
   dialihkan dengan pesan "Akses ditolak" (bukti middleware).

## 11. Catatan

- Tidak ada `node_modules` maupun proses `npm run build`; seluruh gaya ada di `public/css/app.css`.
- Folder `vendor` tidak disertakan dalam ZIP. Jalankan `composer install` sebelum `php artisan serve`.
- Zona waktu aplikasi: `Asia/Jakarta`, locale `id` (nama bulan Indonesia).
