# DesaHub - Website Informasi dan Layanan Desa Tebel

Website informasi dan layanan Desa Tebel, Kabupaten Sidoarjo, dikembangkan dengan Laravel 12, MySQL, Blade, dan Tailwind CSS.

## Fitur

- Beranda, profil desa, perangkat desa, dan berita
- Layanan daring: administrasi kependudukan, surat keterangan desa, perizinan usaha
- Cek status permohonan (dengan nomor registrasi)
- Halaman admin: verifikasi permohonan, kelola berita, kelola perangkat desa

## Pemasangan

```bash
composer install
cp .env.example .env
php artisan key:generate
# atur DB_* , ADMIN_EMAIL, ADMIN_PASSWORD di .env, lalu:
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

Login admin di `/login` memakai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`.

## Catatan keamanan

- Berkas unggahan warga disimpan di penyimpanan **privat** (`storage/app/private`) dan hanya dapat dibuka admin yang sudah login. Jika ada berkas dari versi lama, jalankan: `php artisan berkas:pindahkan-ke-privat`.
- Daftar permohonan tidak ditampilkan di halaman publik. Pelacakan status hanya dengan nomor registrasi lengkap.
- Saat dipasang di server (produksi), atur `APP_ENV=production` dan `APP_DEBUG=false` di `.env`, gunakan HTTPS, dan buat cadangan basis data secara berkala.
- Jangan membagikan file `.env`, dump basis data, atau isi tabel `sessions`.
