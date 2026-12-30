@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Dashboard</h4>
    <a href="{{ route('aduan.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Buat Aduan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Jenis Barang</div>
                <div class="fs-3 fw-bold">{{ $stats['total_barang'] }}</div>
                <div class="small text-danger">{{ $stats['stok_menipis'] }} stok menipis (&le; 5)</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Menunggu</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['menunggu'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Diproses</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['diproses'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Selesai</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['selesai'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Aduan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Barang</th>
                    <th>Jenis</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aduanTerbaru as $a)
                    <tr>
                        <td class="fw-semibold">{{ $a->kode_aduan }}</td>
                        <td>{{ $a->barang->nama_barang }}</td>
                        <td>{{ $a->label_jenis }}</td>
                        <td>{{ $a->user->name }}</td>
                        <td><span class="badge bg-{{ $a->badge_status }}">{{ ucfirst($a->status) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('aduan.show', $a) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada aduan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
