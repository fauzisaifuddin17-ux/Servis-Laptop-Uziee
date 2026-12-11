@extends('layouts.customer')

@section('title', 'Beranda - ServisLaptop')

@section('content')

<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-4">
        <div class="text-center text-white">
            <h1 class="display-5 fw-bolder">Servis Laptop & Toko Sparepart</h1>
            <p class="lead fw-normal text-white-50 mb-4">Perbaikan laptop profesional dan penyedia sparepart serta aksesoris bergaransi</p>
            <a href="{{ route('katalog') }}" class="btn btn-outline-light">Cari Sparepart</a>
        </div>
    </div>
</header>


<section class="py-5">
    <div class="container px-4 px-lg-5 mt-3">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            @forelse($produkTerbaru as $item)
            <div class="col mb-5">
                <div class="card h-100">
                    @if($item->gambar)
                    <img class="card-img-top" src="{{ asset('storage/' . $item->gambar) }}" style="height: 180px; object-fit: cover;" alt="{{ $item->nama_produk }}" />
                    @else
                    <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="height: 180px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                    @endif
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">{{ $item->nama_produk }}</h5>
                            <p class="fw-bold text-dark mb-1">Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
                            <small class="text-muted">Stok: {{ $item->stok }}</small>
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            @auth
                            @if(Auth::user()->role === 'customer')
                            <form action="{{ route('customer.keranjang.tambah', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-dark mt-auto w-100" {{ $item->stok < 1 ? 'disabled' : '' }}>
                                    {{ $item->stok < 1 ? 'Stok Habis' : 'Beli Sekarang' }}
                                </button>
                            </form>
                            @endif
                            @else
                            <a class="btn btn-outline-dark mt-auto w-100" href="{{ route('login') }}">Login untuk Beli</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted">Belum ada produk tersedia.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection