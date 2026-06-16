<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DimProduk extends Model
{
    protected $table = 'dim_produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'kategori',
        'harga',
    ];

    public function penjualan()
    {
        return $this->hasMany(FactPenjualan::class, 'id_produk', 'id_produk');
    }
}
