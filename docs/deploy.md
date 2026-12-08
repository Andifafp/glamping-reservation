# Panduan Deploy Bet Glamping

Penanggung jawab: Hafiz. Deploy dilakukan dari branch `main` setelah `dev` di-merge ke `main`.

## Syarat hosting

- PHP 8.3 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`
- MySQL / MariaDB
- Composer (atau upload folder `vendor` hasil `composer install` di laptop)
- Document root bisa diarahkan ke folder `public`
- Bisa menjalankan perintah `php artisan` (SSH atau terminal hosting)

Pilih hosting yang memenuhi syarat di atas, lalu cek sendiri batas paket gratis/berbayarnya karena sering berubah.

## Langkah

1. **Build aset di laptop** (Vite menghasilkan CSS/JS siap pakai di `public/build`):
   ```
   npm install
   npm run build
   ```
   Upload folder `public/build` juga, karena folder ini tidak ikut ke GitHub.

2. **Ambil kode di server**
   ```
   git clone https://github.com/Andifafp/glamping-reservation.git
   cd glamping-reservation
   git checkout main
   composer install --no-dev --optimize-autoloader
   ```

3. **Buat `.env` produksi** (salin dari `.env.example`):
   ```
   APP_NAME="Bet Glamping"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://alamat-situs-kalian
   APP_LOCALE=id
   APP_TIMEZONE=Asia/Jakarta

   DB_CONNECTION=mysql
   DB_HOST=...
   DB_PORT=3306
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   ```
   `APP_DEBUG=false` wajib di server publik supaya detail error tidak terlihat orang lain.

4. **Siapkan aplikasi**
   ```
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. **Arahkan document root** ke folder `public`.

6. **Scheduler** (untuk `bookings:tidy`). Tambahkan cron di hosting:
   ```
   * * * * * cd /path/ke/glamping-reservation && php artisan schedule:run >> /dev/null 2>&1
   ```
   Kalau hosting tidak mendukung cron, jalankan `php artisan bookings:tidy` manual sebelum demo.

7. **Uji di URL live**
   - Login `admin@demo.test / Admin#2026`, `staff@demo.test / Staff#2026`, `user@demo.test / User#2026`
   - Reservasi baru sampai bayar, cek booking, ajukan pembatalan, staff setujui
   - Upload foto kamar dari dashboard, pastikan tampil di halaman kamar
   - Buka di HP

## Setelah mengubah kode

```
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Ulangi `npm run build` di laptop dan upload ulang `public/build` jika ada perubahan tampilan.

## Daftar cek keamanan

- [ ] `APP_DEBUG=false`
- [ ] `.env` tidak bisa diakses dari browser (document root = `public`)
- [ ] Password akun demo sesuai ketentuan tugas, akun lain tidak memakai password mudah
- [ ] `/dashboard` menolak user biasa (403), `/dashboard/akun` menolak staff (403)
- [ ] User tidak bisa membuka `/reservasi/KODE-ORANG-LAIN/bayar` (403)
