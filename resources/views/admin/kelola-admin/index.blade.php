@extends('layouts.admin')

@section('title', 'Kelola Admin')
@section('page-title', 'Data Akun Admin')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <form method="GET" action="{{ route('admin.kelola-admin.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..." value="{{ $search }}">
                <button type="submit" class="btn btn-outline-secondary">Cari</button>
                @if($search)
                    <a href="{{ route('admin.kelola-admin.index') }}" class="btn btn-outline-danger">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.kelola-admin.create') }}" class="btn btn-primary">+ Tambah Admin</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            {{ $item->name }}
                            @if($item->id === Auth::id())
                                <span class="badge bg-success ms-1">Anda</span>
                            @endif
                        </td>
                        <td>{{ $item->email }}</td>
                        <td><span class="badge bg-primary">{{ $item->role }}</span></td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($item->id !== Auth::id())
                                <form action="{{ route('admin.kelola-admin.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus akun admin ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data admin.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection