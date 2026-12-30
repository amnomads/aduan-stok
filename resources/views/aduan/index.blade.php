@extends('layouts.app')
@section('title', 'Layanan Aduan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Aduan Stok</h4>
    <a href="{{ route('aduan.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Buat Aduan
    </a>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-3">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach (['menunggu', 'diproses', 'selesai', 'ditolak'] as $st)
                <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Barang</th>
                    <th>Jenis Aduan</th>
                    <th>Prioritas</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aduans as $a)
                    <tr>
                        <td class="fw-semibold">{{ $a->kode_aduan }}</td>
                        <td>{{ $a->barang->nama_barang }}</td>
                        <td>{{ $a->label_jenis }}</td>
                        <td>{{ ucfirst($a->prioritas) }}</td>
                        <td>{{ $a->user->name }}</td>
                        <td><span class="badge bg-{{ $a->badge_status }}">{{ ucfirst($a->status) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('aduan.show', $a) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            @if (auth()->user()->isAdmin() || $a->status === 'menunggu')
                                <form action="{{ route('aduan.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus aduan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data aduan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $aduans->links('pagination::bootstrap-5') }}</div>
@endsection
