
**D. `docs/pengujian-laporfas.md`**

```markdown
# Dokumentasi Pengujian LAPORFAS

| Kode | Skenario | Hasil yang diharapkan |
|---|---|---|
| U01 | Registrasi pengguna | Akun berhasil dibuat |
| U02 | Login pengguna | Token atau sesi berhasil dibuat |
| U03 | Logout | Sesi/token tidak dapat digunakan lagi |
| U04 | Melihat kategori | Daftar kategori ditampilkan |
| U05 | Membuat laporan | Laporan tersimpan |
| U06 | Melihat laporan | Data laporan ditampilkan |
| U07 | Pencarian tanpa hasil | Empty state ditampilkan |
| U08 | Akses endpoint tanpa token | Server menolak akses |

## Pengujian tambahan

1. Uji pencarian berdasarkan judul.
2. Uji filter kategori.
3. Uji filter status.
4. Uji upload foto.
5. Uji respons admin.
6. Uji perubahan status.
7. Uji status completed dan rejected agar tidak dapat diubah kembali.

## Catatan hasil

Isi hasil pengujian berdasarkan pengujian nyata.
Jangan menandai semua pengujian berhasil sebelum benar-benar dijalankan.
