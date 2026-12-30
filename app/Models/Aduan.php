<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aduan extends Model
{
    protected $fillable = [
        'kode_aduan',
        'user_id',
        'barang_id',
        'jenis_aduan',
        'jumlah_selisih',
        'prioritas',
        'deskripsi',
        'bukti_foto',
        'status',
        'tanggapan_admin',
        'ditanggapi_pada',
    ];

    protected function casts(): array
    {
        return [
            'ditanggapi_pada' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function getLabelJenisAttribute(): string
    {
        return match ($this->jenis_aduan) {
            'stok_habis'   => 'Stok Habis',
            'selisih_stok' => 'Selisih Stok',
            'barang_rusak' => 'Barang Rusak',
            default        => 'Lainnya',
        };
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'warning text-dark',
            'diproses' => 'info text-dark',
            'selesai'  => 'success',
            'ditolak'  => 'danger',
            default    => 'secondary',
        };
    }
}
