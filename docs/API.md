
# Dokumentasi API LAPORFAS

Semua endpoint menggunakan prefix /api.

Endpoint terlindungi menggunakan Bearer Token Sanctum.

## Kategori

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/categories | Daftar kategori |
| GET | /api/categories/{id} | Detail kategori |
| POST | /api/categories | Tambah kategori |
| PUT | /api/categories/{id} | Edit kategori |
| DELETE | /api/categories/{id} | Hapus kategori |

## Laporan

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/complaints | Daftar laporan |
| GET | /api/complaints/{id} | Detail laporan |
| POST | /api/complaints | Buat laporan |
| PUT | /api/complaints/{id} | Edit laporan |
| DELETE | /api/complaints/{id} | Hapus laporan |

## Tanggapan

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/complaints/{id}/responses | Daftar tanggapan |
| POST | /api/complaints/{id}/responses | Tambah tanggapan |

## Status

| Method | Endpoint | Fungsi |
|---|---|---|
| PATCH | /api/complaints/{id}/status | Ubah status laporan |

## HTTP Status

- 200: berhasil.
- 201: berhasil membuat data.
- 401: belum terautentikasi.
- 403: tidak memiliki izin.
- 404: data tidak ditemukan.
- 422: validasi gagal.
