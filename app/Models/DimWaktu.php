<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DimWaktu extends Model
{
    protected $table = 'dim_waktu';
    protected $primaryKey = 'id_waktu';

    protected $fillable = [
        'tanggal',
        'tahun',
        'bulan',
        'bulan_nama',
        'kuartal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function penjualan()
    {
        return $this->hasMany(FactPenjualan::class, 'id_waktu', 'id_waktu');
    }
}
