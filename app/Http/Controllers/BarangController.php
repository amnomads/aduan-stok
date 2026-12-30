<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $barangs = Barang::when($search, function ($q, $search) {
            $q->where('kode_barang', 'like', "%{$search}%")
              ->orWhere('nama_barang', 'like', "%{$search}%")
              ->orWhere('kategori', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('barang.index', compact('barangs', 'search'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang'   => ['required', 'string', 'max:30', 'unique:barangs,kode_barang'],
            'nama_barang'   => ['required', 'string', 'max:120'],
            'kategori'      => ['required', 'string', 'max:60'],
            'stok'          => ['required', 'integer', 'min:0'],
            'satuan'        => ['required', 'string', 'max:20'],
            'lokasi_gudang' => ['nullable', 'string', 'max:80'],
        ]);

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'kode_barang'   => ['required', 'string', 'max:30', 'unique:barangs,kode_barang,' . $barang->id],
            'nama_barang'   => ['required', 'string', 'max:120'],
            'kategori'      => ['required', 'string', 'max:60'],
            'stok'          => ['required', 'integer', 'min:0'],
            'satuan'        => ['required', 'string', 'max:20'],
            'lokasi_gudang' => ['nullable', 'string', 'max:80'],
        ]);

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }
}
