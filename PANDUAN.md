# Panduan Penggunaan — Buku Tamu Kampus

Aplikasi buku tamu kegiatan kampus berbasis **Laravel 13**, **MySQL**, dan **Composer**.

Repository GitHub (privat): https://github.com/rrifa4415-hub/buku-tamu-kampus

## 1. Fitur

- Manajemen kegiatan: tambah, edit, hapus, status **Aktif/Selesai**
- Buku tamu digital per kegiatan (nama, NIM/NIP/ID, instansi, kategori, HP, pesan)
- Buku tamu otomatis tertutup untuk kegiatan berstatus selesai
- Pencegahan NIM/NIP ganda pada kegiatan yang sama
- Rekap tamu per kegiatan
- Statistik tamu per kategori (Mahasiswa, Dosen, Tamu VIP, Umum)
- Pencarian nama/NIM/instansi dan filter kategori
- Export CSV untuk kebutuhan LPJ
- Tampilan publik dan admin terpisah, tema teal/oranye

Di luar cakupan: pembuatan sertifikat PDF otomatis, scanner QR, notifikasi WhatsApp/Email.

## 2. Kebutuhan

- PHP 8.5 (Laragon)
- Composer 2
- MySQL 8 (Laragon)
- Git

Lokasi PHP 8.5 di komputer ini:

```text
C:\laragon\bin\php\php-8.5.13-nts-Win32-vs17-x64\php.exe
```

## 3. Menjalankan Aplikasi

1. Nyalakan **MySQL Laragon**.
2. Buka terminal:

   ```bat
   cd /d D:\buku-tamu-kampus
   ```

3. Jalankan server:

   ```bat
   C:\laragon\bin\php\php-8.5.13-nts-Win32-vs17-x64\php.exe artisan serve
   ```

4. Buka `http://localhost:8000`.

## 4. Setup dari Nol (komputer lain)

```bat
git clone https://github.com/rrifa4415-hub/buku-tamu-kampus.git
cd buku-tamu-kampus
composer install
copy .env.example .env
php artisan key:generate
```

Buat database:

```sql
CREATE DATABASE buku_tamu_kampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `.env`, lalu:

```bat
php artisan migrate --seed
php artisan serve
```

Seeder membuat 3 kegiatan dan 10 tamu contoh.

## 5. Alur Penggunaan

### Admin / Panitia

1. Buka `/events`.
2. Klik **Tambah Kegiatan**, isi nama, tanggal, lokasi, penyelenggara, status.
3. Bagikan link buku tamu kegiatan:
   `http://localhost:8000/buku-tamu/{id}`
4. Setelah kegiatan berakhir, edit kegiatan dan ubah status menjadi **Selesai**.
5. Buka `/rekap` untuk melihat statistik dan rincian tamu.
6. Gunakan **Export CSV** untuk laporan.

### Tamu

1. Buka `/buku-tamu`.
2. Pilih kegiatan aktif.
3. Isi form, lalu klik **Kirim Buku Tamu**.
4. Data langsung muncul di daftar tamu terbaru dan rekap admin.

## 6. Pengujian

```bat
php artisan test
```

Hasil saat ini: **18 test lulus** (CRUD kegiatan, buku tamu, rekap, filter, export CSV).

Pengujian memakai database terpisah `buku_tamu_kampus_test` (lihat `phpunit.xml`).

## 7. GitHub

Repository sudah terhubung ke remote `origin`.

```bat
git status
git add -A
git commit -m "pesan perubahan"
git push
```

## 8. Catatan Teknis

- PHP 8.5 memakai `pdo_mysql`; ekstensi `zip` masih nonaktif di `php.ini`.
  Jika perlu memasang paket Composer baru, aktifkan `extension=zip` terlebih dahulu.
- MySQL yang dipakai saat pengembangan adalah MySQL Laragon.
- Data XAMPP tidak diubah.
- Zona waktu aplikasi: `Asia/Jakarta`.
- `.env` dan folder `vendor` tidak ikut di-push ke GitHub.
