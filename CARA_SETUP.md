# CRUD Mahasiswa — Laravel 12

CRUD sederhana data mahasiswa: Tambah, Lihat, Edit, Hapus + Search.

---

## Setup (4 langkah)

### 1. Install dependensi
```bash
cd crud_simple
composer install
```

### 2. Buat file .env
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi database
Edit file `.env`:
```
DB_DATABASE=crud_simple
DB_USERNAME=root
DB_PASSWORD=          ← isi password MySQL kamu
```

Buat database di MySQL:
```sql
CREATE DATABASE crud_simple;
```

### 4. Migrate + Seed + Jalankan
```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

Buka: **http://localhost:8000**

---

## Fitur
- ✅ CREATE — Tambah mahasiswa baru
- ✅ READ   — Daftar semua mahasiswa + detail
- ✅ UPDATE — Edit data mahasiswa
- ✅ DELETE — Hapus mahasiswa
- ✅ SEARCH — Cari berdasarkan NIM, nama, jurusan
- ✅ PAGINATION — 10 data per halaman

## Struktur File Penting
```
app/Http/Controllers/MahasiswaController.php  ← semua logika CRUD
app/Models/Mahasiswa.php                       ← model + fillable
database/migrations/..._create_mahasiswas_table.php
database/seeders/DatabaseSeeder.php            ← 8 data dummy
resources/views/mahasiswas/
    index.blade.php   ← daftar + search + delete
    create.blade.php  ← form tambah
    edit.blade.php    ← form edit
    show.blade.php    ← detail
routes/web.php        ← Route::resource(...)
```

## Reset data dummy
```bash
php artisan migrate:fresh --seed
```
