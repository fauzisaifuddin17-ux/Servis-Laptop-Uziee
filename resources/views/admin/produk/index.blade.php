@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page-title', 'Data Produk')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <form method="GET" action="{{ route('admin.produk.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari nama produk..." value="{{ $search }}">
                <button type="submit" class="btn btn-outline-secondary">Cari</button>
                @if($search)
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-danger">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">Id Produk</th>
                        <th width="140">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $index => $item)
                    <tr>
                        <td>{{ $item->id}}</td>
                        <td class="text-center">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="rounded" style="width: 120px; height: 120px; object-fit: cover;">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>{{ $item->nama_produk }}</td>
                        <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $item->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $item->stok }}</span></td>
                        <td>
                            <span class="badge {{ $item->status_produk === 'aktif' ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $item->status_produk === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.produk.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection