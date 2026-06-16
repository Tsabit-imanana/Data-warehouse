<?php

namespace Database\Seeders;

use App\Models\DimPelanggan;
use App\Models\DimProduk;
use App\Models\DimWaktu;
use App\Models\FactPenjualan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DataWarehouseSeeder extends Seeder
{
    public function run(): void
    {
        FactPenjualan::query()->delete();
        DimProduk::query()->delete();
        DimPelanggan::query()->delete();
        DimWaktu::query()->delete();

        $produk = [
            ['kode_produk' => 'P001', 'nama_produk' => 'Laptop Asus VivoBook', 'kategori' => 'Elektronik', 'harga' => 8500000],
            ['kode_produk' => 'P002', 'nama_produk' => 'Smartphone Samsung A55', 'kategori' => 'Elektronik', 'harga' => 5200000],
            ['kode_produk' => 'P003', 'nama_produk' => 'Kemeja Flanel Pria', 'kategori' => 'Pakaian', 'harga' => 175000],
            ['kode_produk' => 'P004', 'nama_produk' => 'Jaket Hoodie Unisex', 'kategori' => 'Pakaian', 'harga' => 250000],
            ['kode_produk' => 'P005', 'nama_produk' => 'Tas Ransel Eiger', 'kategori' => 'Aksesoris', 'harga' => 450000],
        ];
        foreach ($produk as $p) {
            DimProduk::create($p);
        }

        $pelanggan = [
            ['kode_pelanggan' => 'C001', 'nama_pelanggan' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'kota' => 'Surabaya'],
            ['kode_pelanggan' => 'C002', 'nama_pelanggan' => 'Siti Aminah', 'jenis_kelamin' => 'P', 'kota' => 'Sidoarjo'],
            ['kode_pelanggan' => 'C003', 'nama_pelanggan' => 'Agus Wijaya', 'jenis_kelamin' => 'L', 'kota' => 'Malang'],
            ['kode_pelanggan' => 'C004', 'nama_pelanggan' => 'Dewi Lestari', 'jenis_kelamin' => 'P', 'kota' => 'Gresik'],
            ['kode_pelanggan' => 'C005', 'nama_pelanggan' => 'Eko Prasetyo', 'jenis_kelamin' => 'L', 'kota' => 'Surabaya'],
        ];
        foreach ($pelanggan as $c) {
            DimPelanggan::create($c);
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $tanggalList = [
            '2025-01-15', '2025-02-10', '2025-03-05', '2025-04-20', '2025-05-25', '2025-06-12',
        ];
        foreach ($tanggalList as $tgl) {
            $c = Carbon::parse($tgl);
            DimWaktu::create([
                'tanggal' => $c->toDateString(),
                'tahun' => (int) $c->year,
                'bulan' => (int) $c->month,
                'bulan_nama' => $namaBulan[(int) $c->month],
                'kuartal' => (int) ceil($c->month / 3),
            ]);
        }

        $produkAll = DimProduk::all()->keyBy('kode_produk');
        $pelangganAll = DimPelanggan::all()->keyBy('kode_pelanggan');
        $waktuAll = DimWaktu::all()->keyBy(fn ($w) => $w->tanggal->toDateString());

        $fakta = [
            ['P001', 'C001', '2025-01-15', 1],
            ['P002', 'C002', '2025-01-15', 2],
            ['P003', 'C003', '2025-02-10', 3],
            ['P005', 'C004', '2025-02-10', 1],
            ['P002', 'C005', '2025-03-05', 1],
            ['P004', 'C001', '2025-03-05', 2],
            ['P001', 'C003', '2025-04-20', 1],
            ['P003', 'C002', '2025-04-20', 5],
            ['P005', 'C005', '2025-05-25', 2],
            ['P004', 'C004', '2025-05-25', 3],
            ['P002', 'C001', '2025-06-12', 1],
            ['P003', 'C005', '2025-06-12', 4],
        ];

        foreach ($fakta as [$kodeProduk, $kodePelanggan, $tgl, $jumlah]) {
            $p = $produkAll[$kodeProduk];
            $hargaSatuan = $p->harga;
            FactPenjualan::create([
                'id_produk' => $p->id_produk,
                'id_pelanggan' => $pelangganAll[$kodePelanggan]->id_pelanggan,
                'id_waktu' => $waktuAll[$tgl]->id_waktu,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $hargaSatuan * $jumlah,
            ]);
        }
    }
}
