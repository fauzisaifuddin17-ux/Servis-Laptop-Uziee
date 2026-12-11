@extends('layouts.admin')

@section('title', 'Daftar Penjualan')
@section('page-title', 'Transaksi Penjualan')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.penjualan.index') }}" class="d-flex flex-wrap gap-2 mb-3">
            <input type="text" name="search" class="form-control" style="width: 240px;" placeholder="Cari nama pelanggan..." value="{{ $search }}">
            <select name="status" class="form-select" style="width: 180px;">
                <option value="">Semua Status</option>
                @foreach(['Diproses', 'Selesai', 'Dibatalkan'] as $st)
                <option value="{{ $st }}" {{ $status == $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
            @if($search || $status)
            <a href="{{ route('admin.penjualan.index') }}" class="btn btn-outline-danger">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Id Penjualan</th>
                        <th>Id Pelanggan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualan as $item)
                    <tr>
                        <td>#{{ $item->id }}</td>
                        <td>{{$item->user_id}}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d/m/Y H:i') }}</td>
                        <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $item->status_penjualan == 'Selesai' ? 'bg-success' : ($item->status_penjualan == 'Dibatalkan' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $item->status_penjualan }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.penjualan.show', $item->id) }}" class="btn btn-sm btn-info text-white">Lihat Detail & Update Status</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada yang beli</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection