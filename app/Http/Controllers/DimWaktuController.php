<?php

namespace App\Http\Controllers;

use App\Models\DimWaktu;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DimWaktuController extends Controller
{
    private array $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index()
    {
        $items = DimWaktu::orderBy('tanggal')->paginate(10);

        return view('waktu.index', compact('items'));
    }

    public function create()
    {
        return view('waktu.form', ['item' => new DimWaktu()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|unique:dim_waktu,tanggal',
        ]);

        $this->createFromDate($request->input('tanggal'));

        return redirect()->route('waktu.index')->with('success', 'Data hari berhasil ditambahkan ke dimensi waktu.');
    }

    public function destroy(DimWaktu $waktu)
    {
        $waktu->delete();

        return redirect()->route('waktu.index')->with('success', 'Data waktu berhasil dihapus.');
    }

    private function createFromDate(string $tanggal): void
    {
        $c = Carbon::parse($tanggal);
        $bulan = (int) $c->month;

        DimWaktu::create([
            'tanggal' => $c->toDateString(),
            'tahun' => (int) $c->year,
            'bulan' => $bulan,
            'bulan_nama' => $this->namaBulan[$bulan],
            'kuartal' => (int) ceil($bulan / 3),
        ]);
    }
}
