<?php

namespace App\Http\Controllers;

use App\Models\DimProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');

        $kategoriList = DimProduk::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Query 1: Total penjualan per produk
        $query1 = DB::table('fact_penjualan as f')
            ->join('dim_produk as p', 'f.id_produk', '=', 'p.id_produk')
            ->select(
                'p.nama_produk',
                'p.kategori',
                DB::raw('SUM(f.jumlah) as total_terjual'),
                DB::raw('SUM(f.total_harga) as total_pendapatan')
            )
            ->when($kategori, fn ($q) => $q->where('p.kategori', $kategori))
            ->groupBy('p.nama_produk', 'p.kategori')
            ->orderByDesc('total_pendapatan')
            ->get();

        // Query 2: Tren penjualan per bulan
        $query2 = DB::table('fact_penjualan as f')
            ->join('dim_waktu as w', 'f.id_waktu', '=', 'w.id_waktu')
            ->join('dim_produk as p', 'f.id_produk', '=', 'p.id_produk')
            ->select(
                'w.bulan',
                'w.bulan_nama',
                DB::raw('SUM(f.total_harga) as total_pendapatan')
            )
            ->when($kategori, fn ($q) => $q->where('p.kategori', $kategori))
            ->groupBy('w.bulan', 'w.bulan_nama')
            ->orderBy('w.bulan')
            ->get();

        // Query 3: Pelanggan dengan belanja tertinggi
        $query3 = DB::table('fact_penjualan as f')
            ->join('dim_pelanggan as c', 'f.id_pelanggan', '=', 'c.id_pelanggan')
            ->join('dim_produk as p', 'f.id_produk', '=', 'p.id_produk')
            ->select(
                'c.nama_pelanggan',
                DB::raw('SUM(f.total_harga) as total_belanja'),
                DB::raw('COUNT(f.id_penjualan) as jumlah_transaksi')
            )
            ->when($kategori, fn ($q) => $q->where('p.kategori', $kategori))
            ->groupBy('c.nama_pelanggan')
            ->orderByDesc('total_belanja')
            ->get();

        $totalPendapatan = $query1->sum('total_pendapatan');
        $totalUnit = $query1->sum('total_terjual');
        $totalTransaksi = $query3->sum('jumlah_transaksi');

        return view('dashboard', compact(
            'query1',
            'query2',
            'query3',
            'kategoriList',
            'kategori',
            'totalPendapatan',
            'totalUnit',
            'totalTransaksi'
        ));
    }
}
