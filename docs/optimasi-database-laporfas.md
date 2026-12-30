# Optimasi Database LAPORFAS

## 1. Tujuan

Optimasi database dilakukan agar pencarian dan penyaringan laporan
dapat berjalan lebih efisien ketika jumlah data bertambah.

## 2. Pemeriksaan struktur tabel

Periksa struktur tabel terlebih dahulu:

```sql
DESCRIBE complaints;
SHOW INDEX FROM complaints;
