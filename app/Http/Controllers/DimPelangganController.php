<?php

namespace App\Http\Controllers;

use App\Models\DimPelanggan;
use Illuminate\Http\Request;

class DimPelangganController extends Controller
{
    public function index()
    {
        $items = DimPelanggan::orderBy('id_pelanggan')->paginate(10);

        return view('pelanggan.index', compact('items'));
    }

    public function create()
    {
        return view('pelanggan.form', ['item' => new DimPelanggan()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        DimPelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(DimPelanggan $pelanggan)
    {
        return view('pelanggan.form', ['item' => $pelanggan]);
    }

    public function update(Request $request, DimPelanggan $pelanggan)
    {
        $data = $this->validateData($request, $pelanggan->id_pelanggan);
        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(DimPelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'kode_pelanggan' => 'required|string|max:20|unique:dim_pelanggan,kode_pelanggan,' . $id . ',id_pelanggan',
            'nama_pelanggan' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'kota' => 'required|string|max:50',
        ]);
    }
}
