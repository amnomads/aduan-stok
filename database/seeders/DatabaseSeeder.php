<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@perusahaan.com'],
            [
                'name'       => 'Admin Gudang',
                'departemen' => 'Logistik',
                'role'       => 'admin',
                'password'   => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'karyawan@perusahaan.com'],
            [
                'name'       => 'Budi Santoso',
                'departemen' => 'Operasional',
                'role'       => 'karyawan',
                'password'   => Hash::make('password'),
            ]
        );

        $items = [
            ['kode_barang' => 'BRG-001', 'nama_barang' => 'Kertas HVS A4 80gsm', 'kategori' => 'ATK', 'stok' => 15, 'satuan' => 'rim', 'lokasi_gudang' => 'Rak A1'],
            ['kode_barang' => 'BRG-002', 'nama_barang' => 'Tinta Printer Hitam', 'kategori' => 'ATK', 'stok' => 3, 'satuan' => 'botol', 'lokasi_gudang' => 'Rak A2'],
            ['kode_barang' => 'BRG-003', 'nama_barang' => 'Sarung Tangan Safety', 'kategori' => 'K3', 'stok' => 25, 'satuan' => 'pasang', 'lokasi_gudang' => 'Rak B1'],
            ['kode_barang' => 'BRG-004', 'nama_barang' => 'Lakban Bening', 'kategori' => 'Packing', 'stok' => 4, 'satuan' => 'roll', 'lokasi_gudang' => 'Rak C1'],
        ];

        foreach ($items as $item) {
            Barang::updateOrCreate(['kode_barang' => $item['kode_barang']], $item);
        }
    }
}
