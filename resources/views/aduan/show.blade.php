@extends('layouts.app')
@section('title', 'Detail Aduan')

@section('content')
<div class="row g-3">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">{{ $aduan->kode_aduan }}</span>
                <span class="badge bg-{{ $aduan->badge_status }}">{{ ucfirst($aduan->status) }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Barang</dt>
                    <dd class="col-sm-8">{{ $aduan->barang->kode_barang }} — {{ $aduan->barang->nama_barang }}</dd>

                    <dt class="col-sm-4">Pelapor</dt>
                    <dd class="col-sm-8">{{ $aduan->user->name }} ({{ $aduan->user->departemen }})</dd>

                    <dt class="col-sm-4">Jenis Aduan</dt>
                    <dd class="col-sm-8">{{ $aduan->label_jenis }}</dd>

                    <dt class="col-sm-4">Jumlah Selisih</dt>
                    <dd class="col-sm-8">{{ $aduan->jumlah_selisih ?? '-' }}</dd>

                    <dt class="col-sm-4">Prioritas</dt>
                    <dd class="col-sm-8">{{ ucfirst($aduan->prioritas) }}</dd>

                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $aduan->deskripsi }}</dd>

                    <dt class="col-sm-4">Bukti Foto</dt>
                    <dd class="col-sm-8">
                        @if ($aduan->bukti_foto)
                            <img src="{{ asset('storage/' . $aduan->bukti_foto) }}" class="img-fluid rounded border" style="max-height: 260px;" alt="Bukti foto">
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Tanggapan Admin</div>
            <div class="card-body">
                @if (auth()->user()->isAdmin())
                    <form action="{{ route('aduan.tanggapi', $aduan) }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Ubah Status</label>
                            <select name="status" class="form-select" required>
                                @foreach (['menunggu', 'diproses', 'selesai', 'ditolak'] as $st)
                                    <option value="{{ $st }}" {{ $aduan->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggapan</label>
                            <textarea name="tanggapan_admin" rows="4" class="form-control" required>{{ old('tanggapan_admin', $aduan->tanggapan_admin) }}</textarea>
                        </div>
                        <button class="btn btn-primary w-100">Simpan Tanggapan</button>
                    </form>
                @else
                    @if ($aduan->tanggapan_admin)
                        <p class="mb-2">{{ $aduan->tanggapan_admin }}</p>
                        <small class="text-muted">Diperbarui: {{ $aduan->ditanggapi_pada?->format('d M Y H:i') }}</small>
                    @else
                        <p class="text-muted mb-0">Belum ada tanggapan dari admin.</p>
                    @endif
                @endif
            </div>
        </div>
        <a href="{{ route('aduan.index') }}" class="btn btn-light btn-sm mt-3">&larr; Kembali ke Daftar Aduan</a>
    </div>
</div>
@endsection
