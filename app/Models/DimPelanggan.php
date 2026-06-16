<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DimPelanggan extends Model
{
    protected $table = 'dim_pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'jenis_kelamin',
        'kota',
    ];

    public function penjualan()
    {
        return $this->hasMany(FactPenjualan::class, 'id_pelanggan', 'id_pelanggan');
    }
}
