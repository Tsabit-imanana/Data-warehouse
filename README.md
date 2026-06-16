# Data Warehouse - Toko Retail Online

Website tugas UAS mata kuliah **Data Warehouse** (UPN "Veteran" Jawa Timur).
Aplikasi berbasis **Laravel 13** yang mengimplementasikan **Star Schema** dengan 3 bagian utama:

1. **CRUD Dimensi** — mengelola `dim_produk`, `dim_pelanggan`, dan `dim_waktu`
2. **CRUD Fakta** — mengelola transaksi `fact_penjualan`
3. **Dashboard** — laporan analisis Data Warehouse (3 visualisasi + fitur OLAP Slice)

---

## Rancangan Star Schema (ERD)

```mermaid
erDiagram
    dim_produk    ||--o{ fact_penjualan : "id_produk"
    dim_pelanggan ||--o{ fact_penjualan : "id_pelanggan"
    dim_waktu     ||--o{ fact_penjualan : "id_waktu"

    dim_produk {
        int id_produk PK
        varchar kode_produk
        varchar nama_produk
        varchar kategori
        decimal harga
    }
    dim_pelanggan {
        int id_pelanggan PK
        varchar kode_pelanggan
        varchar nama_pelanggan
        enum jenis_kelamin
        varchar kota
    }
    dim_waktu {
        int id_waktu PK
        date tanggal
        int tahun
        int bulan
        varchar bulan_nama
        int kuartal
    }
    fact_penjualan {
        int id_penjualan PK
        int id_produk FK
        int id_pelanggan FK
        int id_waktu FK
        int jumlah
        decimal harga_satuan
        decimal total_harga
    }
```

---

## Cara Menjalankan

Prasyarat: PHP 8.2+, Composer, MySQL/MariaDB.

```bash
# 1. Install dependency
composer install

# 2. Salin .env dan generate key (jika belum)
cp .env.example .env
php artisan key:generate

# 3. Atur koneksi database di .env
#    DB_DATABASE=data_warehouse
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Buat tabel + isi data sampel
php artisan migrate:fresh --seed

# 5. Jalankan server
php artisan serve
```

Buka `http://127.0.0.1:8000`.

> Alternatif: import langsung skema + data + query dari file
> `database/sql/data_warehouse.sql` ke MySQL.

---

## Struktur Fitur

| Menu | Route | Keterangan |
|------|-------|------------|
| Dashboard | `/` | 3 visualisasi + filter Slice kategori |
| Dimensi Produk | `/produk` | CRUD penuh (Create, Read, Update, Delete) |
| Dimensi Pelanggan | `/pelanggan` | CRUD penuh |
| Dimensi Waktu | `/waktu` | Create data hari (otomatis isi tahun/bulan/kuartal) + Delete |
| Fakta Penjualan | `/fakta` | CRUD penuh, `total_harga` dihitung otomatis |

## 3 Query Bisnis (Soal 3)

1. **Total penjualan per produk** → `nama_produk, total_terjual, total_pendapatan`
2. **Tren penjualan per bulan** → `bulan_nama, total_pendapatan`
3. **Pelanggan dengan belanja tertinggi** → `nama_pelanggan, total_belanja, jumlah_transaksi`

SQL lengkap ada di `database/sql/data_warehouse.sql`.

## Dashboard (Soal 5)

- **Bar chart** — Total penjualan per produk (Query 1)
- **Line chart** — Tren penjualan per bulan (Query 2)
- **Tabel** — Pelanggan dengan belanja tertinggi (Query 3)
- **OLAP Slice** — dropdown filter kategori; saat dipilih, seluruh chart & tabel ikut berubah.
