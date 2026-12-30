@extends('layouts.app')
@section('title', 'Buat Aduan')

@section('content')
<div class="card border-0 shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white fw-semibold">Form Aduan Stok Barang</div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('aduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Pilih Barang</label>
                    <select name="barang_id" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $b)
                            <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->kode_barang }} — {{ $b->nama_barang }} (Stok: {{ $b->stok }} {{ $b->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Aduan</label>
                    <select name="jenis_aduan" class="form-select" required>
                        <option value="stok_habis">Stok Habis</option>
                        <option value="selisih_stok">Selisih Stok</option>
                        <option value="barang_rusak">Barang Rusak</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jumlah Selisih / Rusak</label>
                    <input type="number" name="jumlah_selisih" value="{{ old('jumlah_selisih') }}" min="0" class="form-control" placeholder="Opsional">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Prioritas</label>
                    <select name="prioritas" class="form-select" required>
                        <option value="rendah">Rendah</option>
                        <option value="sedang" selected>Sedang</option>
                        <option value="tinggi">Tinggi</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Deskripsi Aduan</label>
                    <textarea name="deskripsi" rows="4" class="form-control" placeholder="Jelaskan kondisi stok secara singkat..." required>{{ old('deskripsi') }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Bukti Foto (opsional, maks. 2 MB)</label>
                    <input type="file" name="bukti_foto" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Kirim Aduan</button>
                <a href="{{ route('aduan.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
