@extends('layouts.admin')

@section('title', 'Kelola Servis Laptop')
@section('page-title', 'Data Pengajuan Servis')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.servis.index') }}" class="d-flex flex-wrap gap-2 mb-3">
            <input type="text" name="search" class="form-control" style="width: 240px;" placeholder="Cari pelanggan / merk laptop..." value="{{ $search }}">
            <select name="status" class="form-select" style="width: 210px;">
                <option value="">Semua Status</option>
                @foreach(['Menunggu Konfirmasi', 'Diperiksa', 'Sedang Dikerjakan', 'Selesai', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ $status == $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
            @if($search || $status)
                <a href="{{ route('admin.servis.index') }}" class="btn btn-outline-danger">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">Id Servis</th>
                        <th width="50">Id Pelanggan</th>
                        <th>Nama Pelanggan</th>
                        <th>Merk Laptop</th>
                        <th>Keluhan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($servis as $index => $item)
                    <tr>
                        <td>#{{ $item->id }}</td>
                        <td>{{$item->user_id}}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ $item->merk_laptop }}</td>
                        <td style="min-width: 220px; white-space: normal">{{$item->keluhan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td><span class="badge bg-info text-dark">{{ $item->status_servis }}</span></td>
                        <td>{{ $item->catatan_admin ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.servis.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.servis.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data servis ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada pengajuan servis min</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection