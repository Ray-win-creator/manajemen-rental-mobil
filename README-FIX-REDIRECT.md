# Cara Mengatasi Masalah Redirect Loop

Jika Anda mengalami masalah redirect loop, ikuti langkah-langkah berikut:

## Langkah 1: Bersihkan Session dan Cookies

1. Akses file berikut di browser Anda:
   ```
   http://127.0.0.1:8000/clear-all-sessions.php
   ```

2. Atau hapus cookies secara manual:
   - Buka Developer Tools (F12)
   - Pergi ke tab Application (Chrome) atau Storage (Firefox)
   - Di bagian Cookies, hapus semua cookies untuk domain localhost atau 127.0.0.1

## Langkah 2: Restart Server

1. Hentikan server Laravel yang sedang berjalan (Ctrl+C)
2. Jalankan kembali server dengan perintah:
   ```
   cd D:\manajemen_rental_mobil
   php artisan serve
   ```

## Langkah 3: Akses Aplikasi

1. Buka browser dan akses:
   ```
   http://127.0.0.1:8000
   ```

## Jika Masalah Masih Berlanjut

1. Hapus folder `storage/framework/sessions` secara manual
2. Buat ulang folder tersebut:
   ```
   mkdir storage/framework/sessions
   ```
3. Jalankan perintah berikut:
   ```
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan cache:clear
   ```

## Informasi Tambahan

- Semua autentikasi sekarang menggunakan session PHP native
- Middleware auth telah dinonaktifkan untuk mencegah redirect loop
- Pengecekan autentikasi dilakukan secara manual di setiap controller