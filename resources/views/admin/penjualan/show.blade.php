@extends('layouts.admin')

@section('title', 'Detail Penjualan')
@section('page-title', 'Detail Transaksi #' . $penjualan->id)

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <p class="mb-1"><strong>Pelanggan:</strong> {{ $penjualan->user->name ?? '-' }}</p>
                <p class="mb-1"><strong>Id Pelanggan:</strong>{{$penjualan->user_id}}</p>
                <p class="mb-1"><strong>No. HP:</strong> {{ $penjualan->user->no_hp ?? '-' }}</p>
                <p class="mb-0"><strong>Alamat:</strong> {{ $penjualan->user->alamat ?? '-' }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d/m/Y H:i') }}</p>
                <p class="mb-1"><strong>Total:</strong> <span class="fw-bold text-primary">Rp{{ number_format($penjualan->total_harga, 0, ',', '.') }}</span></p>
                <form action="{{ route('admin.penjualan.updateStatus', $penjualan->id) }}" method="POST" class="d-flex gap-2 align-items-center mt-2">
                    @csrf
                    @method('PATCH')
                    <select name="status_penjualan" class="form-select form-select-sm" style="width: 160px;">
                        @foreach(['Diproses', 'Selesai', 'Dibatalkan'] as $st)
                        <option value="{{ $st }}" {{ $penjualan->status_penjualan == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Update Status</button>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-3">
                <thead class="table-light">
                    <tr>
                        <th width="50">Id Produk</th>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan->detailPenjualan as $detail)
                    <tr>
                        <td>{{$detail->produk_id}}</td>
                        <td>{{ $detail->produk->nama_produk ?? '-' }}</td>
                        <td>Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="{{ route('admin.penjualan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection