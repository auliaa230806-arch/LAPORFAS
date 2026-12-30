# Panduan Deployment LAPORFAS

## 1. Persiapan

- PHP 8.2 atau lebih baru.
- Composer.
- MySQL.
- Node.js dan NPM.
- Hosting yang mendukung Laravel 12.

## 2. Konfigurasi environment

Atur konfigurasi produksi:

APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-aplikasi.example

Isi konfigurasi database sesuai informasi hosting.

Jangan mengunggah file .env ke GitHub.

## 3. Instalasi dependency

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
