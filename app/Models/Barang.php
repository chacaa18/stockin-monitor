<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $fillable = [
        'kode_barcode',
        'nama_barang',
        'kategori',
        'satuan',
        'stok',
    ];

    public function detailPenerimaan()
    {
        return $this->hasMany(DetailPenerimaan::class);
    }
}