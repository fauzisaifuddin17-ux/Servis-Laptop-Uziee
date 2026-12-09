@extends('layouts.customer')

@section('title', 'Servis Saya')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Riwayat Pengajuan Servis</h3>
            <a href="{{ route('customer.servis.create') }}" class="btn btn-dark">+ Ajukan Servis Laptop</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Merek Laptop</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Catatan Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($servis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                                <td>{{ $item->merk_laptop }}</td>
                                <td>{{ $item->keluhan }}</td>
                                <td>
                                    <span class="badge {{ $item->status_servis == 'Selesai' ? 'bg-success' : ($item->status_servis == 'Ditolak' ? 'bg-danger' : 'bg-info text-dark') }}">
                                        {{ $item->status_servis }}
                                    </span>
                                </td>
                                <td>{{ $item->catatan_admin ?? 'Belom ada catatan' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada pengajuan servis laptop, yokk segara ajukan ach</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection