<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'stok',
        'satuan',
        'lokasi_gudang',
    ];

    public function aduans()
    {
        return $this->hasMany(Aduan::class);
    }
}
