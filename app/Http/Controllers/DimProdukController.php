<?php

namespace App\Http\Controllers;

use App\Models\DimProduk;
use Illuminate\Http\Request;

class DimProdukController extends Controller
{
    public function index()
    {
        $items = DimProduk::orderBy('id_produk')->paginate(10);

        return view('produk.index', compact('items'));
    }

    public function create()
    {
        return view('produk.form', ['item' => new DimProduk()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        DimProduk::create($data);

        return redirect()->route('produk.index')->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function edit(DimProduk $produk)
    {
        return view('produk.form', ['item' => $produk]);
    }

    public function update(Request $request, DimProduk $produk)
    {
        $data = $this->validateData($request, $produk->id_produk);
        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(DimProduk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Data produk berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'kode_produk' => 'required|string|max:20|unique:dim_produk,kode_produk,' . $id . ',id_produk',
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
        ]);
    }
}
