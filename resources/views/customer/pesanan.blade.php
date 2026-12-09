@extends('layouts.customer')

@section('title', 'Riwayat Pesanan')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h3 class="fw-bold mb-4">Riwayat Pesanan Saya</h3>

        @forelse($pesanan as $trx)
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span><strong>Transaksi #{{ $trx->id }}</strong> — {{ \Carbon\Carbon::parse($trx->tanggal_penjualan)->format('d/m/Y H:i') }}</span>
                <span class="badge {{ $trx->status_penjualan == 'Selesai' ? 'bg-success' : ($trx->status_penjualan == 'Dibatalkan' ? 'bg-danger' : 'bg-warning text-dark') }}">
                    {{ $trx->status_penjualan }}
                </span>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-2">
                    @foreach($trx->detailPenjualan as $detail)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $detail->produk->nama_produk ?? '-' }} ({{ $detail->jumlah }}x @ Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }})</span>
                        <strong>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                    </li>
                    @endforeach
                </ul>
                <div class="text-end">
                    <strong>Total Bayar: Rp{{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
        @empty
        <div class="alert alert-info">Anda belum memiliki riwayat pesanan.</div>
        @endforelse
    </div>
</section>
@endsection