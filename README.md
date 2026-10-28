# RuangKos

RuangKos adalah aplikasi Laravel untuk mencatat dan mengelola inventaris aset kos.

## Fitur

- Ringkasan jumlah unit, kategori, estimasi nilai aset, dan aset yang perlu diperiksa.
- Tambah, lihat detail, ubah, dan hapus data aset.
- Pencarian berdasarkan nama aset atau lokasi, serta filter kategori dan kondisi.
- Data aset mencakup kategori, lokasi/kamar, jumlah, kondisi, status penggunaan, tanggal pembelian, harga per unit, dan catatan.

## Menjalankan aplikasi

Pastikan PHP dan Composer tersedia, lalu jalankan:

```sh
composer install
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000`. Secara default aplikasi menggunakan SQLite pada `database/database.sqlite`.

Jalankan pengujian dengan:

```sh
php artisan test
```
