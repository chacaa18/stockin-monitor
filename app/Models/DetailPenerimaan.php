<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenerimaan extends Model
{
    protected $table = 'detail_penerimaan';
    protected $fillable = [
        'penerimaan_id',
        'barang_id',
        'qty',
        'harga_satuan',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function penerimaan()
    {
        return $this->belongsTo(Penerimaan::class);
    }
}