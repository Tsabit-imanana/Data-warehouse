<?php

namespace App\Http\Controllers;

use App\Models\DimPelanggan;
use App\Models\DimProduk;
use App\Models\DimWaktu;
use App\Models\FactPenjualan;
use Illuminate\Http\Request;

class FactPenjualanController extends Controller
{
    public function index()
    {
        $items = FactPenjualan::with(['produk', 'pelanggan', 'waktu'])
            ->orderByDesc('id_penjualan')
            ->paginate(10);

        return view('fakta.index', compact('items'));
    }

    public function create()
    {
        return view('fakta.form', [
            'item' => new FactPenjualan(),
        ] + $this->dropdownData());
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['total_harga'] = $data['jumlah'] * $data['harga_satuan'];
        FactPenjualan::create($data);

        return redirect()->route('fakta.index')->with('success', 'Data transaksi berhasil ditambahkan.');
    }

    public function edit(FactPenjualan $fakta)
    {
        return view('fakta.form', [
            'item' => $fakta,
        ] + $this->dropdownData());
    }

    public function update(Request $request, FactPenjualan $fakta)
    {
        $data = $this->validateData($request);
        $data['total_harga'] = $data['jumlah'] * $data['harga_satuan'];
        $fakta->update($data);

        return redirect()->route('fakta.index')->with('success', 'Data transaksi berhasil diperbarui.');
    }

    public function destroy(FactPenjualan $fakta)
    {
        $fakta->delete();

        return redirect()->route('fakta.index')->with('success', 'Data transaksi berhasil dihapus.');
    }

    private function dropdownData(): array
    {
        return [
            'produkList' => DimProduk::orderBy('nama_produk')->get(),
            'pelangganList' => DimPelanggan::orderBy('nama_pelanggan')->get(),
            'waktuList' => DimWaktu::orderBy('tanggal')->get(),
        ];
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'id_produk' => 'required|exists:dim_produk,id_produk',
            'id_pelanggan' => 'required|exists:dim_pelanggan,id_pelanggan',
            'id_waktu' => 'required|exists:dim_waktu,id_waktu',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
        ]);
    }
}
