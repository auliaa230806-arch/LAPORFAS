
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
 -PHPUnit


## Fitur

### Masyarakat
- Registrasi dan login.
- Membuat laporan.
- Mengedit laporan milik sendiri yang masih pending.
- Melihat status laporan.
- Melihat tanggapan admin.
- Upload bukti foto.
- Mencari dan memfilter laporan.

### Admin
- Login.
- Mengelola kategori.
- Melihat laporan.
- Memberikan tanggapan.
- Mengubah status laporan.
- Melihat riwayat status.


## Instalasi

Clone repository:

    git clone <URL_REPOSITORY>

Masuk folder:

    cd LAPORFAS-main

Install dependency:

    composer install

Install dependency frontend:

    npm install

Buat file environment:

    cp .env.example .env

Generate application key:

    php artisan key:generate

Buat database MySQL:

    CREATE DATABASE lapor_fas;

Konfigurasi .env:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=lapor_fas
    DB_USERNAME=root
    DB_PASSWORD=

Jalankan migration:

    php artisan migrate

Buat symbolic link storage:

    php artisan storage:link

Build frontend:

    npm run build

Jalankan aplikasi:

    php artisan serve

Buka:

    http://127.0.0.1:8000

## Pengujian API

Import file docs/LAPORFAS.postman_collection.json
ke Postman.

## 6. Akun Pengujian

Akun masyarakat fiktif:

    Email: masyarakat@example.test
    Password: password123

Akun admin fiktif:

    Email: admin@example.test
    Password: password123

Catatan:
Akun di atas merupakan contoh data pengujian.
Akun harus dibuat melalui seeder atau proses registrasi
di lingkungan pengujian. Registrasi publik hanya menghasilkan
role masyarakat.

Jangan gunakan password pribadi pada dokumentasi publik.

## 7. Pengujian

Jalankan seluruh pengujian:

    php artisan test

Pengujian mencakup:

- U01: Membuat laporan.
- U02: Validasi penyelesaian laporan.
- U03: Validasi input.
- U04: Autentikasi API.
- U05: Hak akses masyarakat.
- U06: Tanggapan dan perubahan status.
- U07: Pencarian dan reset filter.
- U08: Penggunaan API.

## 8. Postman

Import:

    docs/LAPORFAS.postman_collection.json

Gunakan Bearer Token hasil login.

## 9. Dokumentasi

- docs/API.md
- docs/logbook.md
- docs/penggunaan-ai.md
- docs/LAPORFAS.postman_collection.json

## 10. Deployment

URL aplikasi:

    <ISI_URL_DEPLOY_AKTUAL>

Pastikan konfigurasi produksi:

    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://DOMAIN-AKTUAL

## 11. Kontributor

1. Agung Andi Panguriseng
2. Aulia Al Fahira.A
3. Kezia Kongkolu
4. Jems
5. Desriani Tandisau

## 12. Lisensi

Proyek akademik UAS Pengembangan Web..
