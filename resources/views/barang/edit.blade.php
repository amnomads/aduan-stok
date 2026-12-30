@extends('layouts.app')
@section('title', 'Edit Barang')

@section('content')
<div class="card border-0 shadow-sm col-md-7 mx-auto">
    <div class="card-header bg-white fw-semibold">Edit Data Barang</div>
    <div class="card-body">
        <form action="{{ route('barang.update', $barang) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $barang->kategori) }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" min="0" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan) }}" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Lokasi Gudang</label>
                    <input type="text" name="lokasi_gudang" value="{{ old('lokasi_gudang', $barang->lokasi_gudang) }}" class="form-control">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('barang.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
