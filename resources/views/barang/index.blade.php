@extends('layouts.app')
@section('title', 'Stok Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Stok Barang</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
    @endif
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode, nama, atau kategori...">
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-secondary">Cari</button>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Lokasi</th>
                    @if (auth()->user()->isAdmin())
                        <th class="text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $b)
                    <tr>
                        <td class="fw-semibold">{{ $b->kode_barang }}</td>
                        <td>{{ $b->nama_barang }}</td>
                        <td>{{ $b->kategori }}</td>
                        <td>
                            <span class="badge {{ $b->stok <= 5 ? 'bg-danger' : 'bg-success' }}">
                                {{ $b->stok }} {{ $b->satuan }}
                            </span>
                        </td>
                        <td>{{ $b->lokasi_gudang ?? '-' }}</td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-end">
                                <a href="{{ route('barang.edit', $b) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('barang.destroy', $b) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Data barang kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $barangs->links('pagination::bootstrap-5') }}</div>
@endsection
