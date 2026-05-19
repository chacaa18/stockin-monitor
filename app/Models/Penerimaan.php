<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerimaan extends Model
{
    protected $table = 'penerimaan';
    protected $fillable = [
        'nomor_nota',
        'tanggal',
        'supplier',
        'keterangan',
    ];

    public function detail()
    {
        return $this->hasMany(DetailPenerimaan::class);
    }
}