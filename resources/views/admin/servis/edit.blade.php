@extends('layouts.admin')

@section('title', 'Proses Servis Laptop')
@section('page-title', 'Update Status & Catatan Servis')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="mb-4 p-3 bg-light rounded border">
            <h6 class="fw-bold mb-2">Detail Pengajuan Servis</h6>
            <p class="mb-1"><strong>Pelanggan:</strong> {{ $servis->user->name ?? 'pelanggan menghilang dari lane' }} ({{ $servis->user->no_hp ?? 'No HP belum diisi' }})</p>
            <p class="mb-1"><strong>Id Pelanggan:</strong> {{$servis->user_id}}</p>
            <p class="mb-1"><strong>Merk Laptop:</strong> {{ $servis->merk_laptop }}</p>
            <p class="mb-0"><strong>Keluhan:</strong> {{ $servis->keluhan }}</p>
        </div>

        <form method="POST" action="{{ route('admin.servis.update', $servis->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Status Servis</label>
                <select name="status_servis" class="form-select @error('status_servis') is-invalid @enderror" required>
                    @foreach(['Menunggu Konfirmasi', 'Diperiksa', 'Sedang Dikerjakan', 'Selesai', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ old('status_servis', $servis->status_servis) == $st ? 'selected' : '' }}>
                        {{ $st }}
                    </option>
                    @endforeach
                </select>
                @error('status_servis')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan admin/teknisi</label>
                <textarea name="catatan_admin" class="form-control @error('catatan_admin') is-invalid @enderror" rows="3" placeholder="isi catatanya min">{{ old('catatan_admin', $servis->catatan_admin) }}</textarea>
                @error('catatan_admin')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.servis.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection