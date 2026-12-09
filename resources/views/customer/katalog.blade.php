@extends('layouts.customer')

@section('title', 'Katalog Produk')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h3 class="fw-bold mb-3">Katalog Sparepart Laptop</h3>

        <form method="GET" action="{{ route('katalog') }}" class="d-flex gap-2 mb-4" style="max-width: 480px;">
            <input type="text" name="search" class="form-control" placeholder="Cari produk (misal: SSD, RAM)..." value="{{ $search }}">
            <button type="submit" class="btn btn-dark">Cari</button>
            @if($search)
                <a href="{{ route('katalog') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            @forelse($produk as $item)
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
                            <p class="small text-muted mb-2">{{ Str::limit($item->deskripsi, 55) }}</p>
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
            <div class="col-12">
                <div class="alert alert-info text-center">Produk tidak ditemukan.</div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection