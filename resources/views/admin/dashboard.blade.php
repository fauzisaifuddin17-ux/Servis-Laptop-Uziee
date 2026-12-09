@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Total Produk</h6>
                <h2 class="fw-bold mb-0">{{ $totalProduk }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Produk Stok Habis</h6>
                <h2 class="fw-bold text-danger mb-0">{{ $stokHabis }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Servis Menunggu</h6>
                <h2 class="fw-bold text-warning mb-0">{{ $servisMenunggu }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Total Penjualan</h6>
                <h2 class="fw-bold text-success mb-0">{{ $totalPenjualan }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection