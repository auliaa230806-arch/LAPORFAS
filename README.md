
# LAPORFAS

Sistem Informasi Pelaporan Kerusakan Fasilitas Umum Berbasis Web.

## Deskripsi

LAPORFAS adalah aplikasi yang membantu masyarakat melaporkan kerusakan
fasilitas umum dan membantu admin memantau serta menindaklanjuti laporan.

## Teknologi

- Laravel 12
- PHP
- MySQL
- Blade
- Tailwind CSS
- Git dan GitHub
- Postman
- Laravel Sanctum

## Fitur

- Registrasi dan login
- Role admin dan masyarakat
- Pengelolaan kategori
- CRUD laporan kerusakan
- Upload foto bukti
- Tanggapan admin
- Perubahan status laporan
- Riwayat perubahan status
- REST API

## Instalasi

1. Clone repository.
2. Jalankan composer install.
3. Salin .env.example menjadi .env.
4. Buat database lapor_fas.
5. Atur konfigurasi database di .env.
6. Jalankan php artisan key:generate.
7. Jalankan php artisan migrate --seed.
8. Jalankan php artisan storage:link.
9. Jalankan npm install.
10. Jalankan npm run build.
11. Jalankan php artisan serve.

## Pengujian API

Import file docs/LAPORFAS.postman_collection.json
ke Postman.

## Akun pengujian lokal

Admin:
- Email: admin@laporfas.test
- Password: AdminLaporfas123!

Ganti password tersebut sebelum aplikasi digunakan di lingkungan produksi.
