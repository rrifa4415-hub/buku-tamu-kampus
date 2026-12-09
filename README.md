# Buku Tamu Kampus

Aplikasi buku tamu kegiatan kampus berbasis **Laravel 13** dan **MySQL**.

## Status Pengembangan

**Tahap 1 — Setup proyek (selesai)**

- [x] Project Laravel dibuat dengan Composer
- [x] Konfigurasi `.env` (nama aplikasi, locale, database)
- [x] Database `buku_tamu_kampus` dibuat
- [x] Migration bawaan Laravel dijalankan
- [x] Repository Git diinisialisasi

**Tahap 2 — Database & model (selesai)**

- [x] Migration tabel `events` dan `guests`
- [x] Model `Event` dan `Guest` + relasi Eloquent
- [x] Factory untuk data uji
- [x] Seeder data contoh (3 kegiatan, 10 tamu)
- [x] Zona waktu aplikasi `Asia/Jakarta`

**Tahap berikutnya (belum dikerjakan)**

- [ ] Controller + route daftar kegiatan
- [ ] CRUD kegiatan (tambah, edit, hapus)
- [ ] Halaman form buku tamu per kegiatan
- [ ] Rekap, filter, dan statistik
- [ ] Push repository ke GitHub

## Kebutuhan

- PHP 8.5 (Laragon)
- Composer 2
- MySQL 8 (Laragon)
- Git

## Menjalankan Aplikasi

1. Nyalakan MySQL Laragon.
2. Buka terminal di folder proyek:

   ```bat
   cd /d D:\buku-tamu-kampus
   ```

3. Jalankan server:

   ```bat
   C:\laragon\bin\php\php-8.5.13-nts-Win32-vs17-x64\php.exe artisan serve
   ```

4. Buka `http://localhost:8000`.

## Konfigurasi Database

Nilai default di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=buku_tamu_kampus
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL memakai password, sesuaikan `DB_PASSWORD`.
