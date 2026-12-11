@extends('layouts.customer')

@section('title', 'Keranjang Belanja')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h3 class="fw-bold mb-4">Keranjang Belanja Anda</h3>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                @if(empty($keranjang))
                    <p class="text-muted mb-3">Keranjang masih kosong, kuy ah belanja.</p>
                    <a href="{{ route('home') }}" class="btn btn-dark btn-sm">Belanja Sekarang</a>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th width="170">Jumlah</th>
                                    <th>Subtotal</th>
                                    <th width="90">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($keranjang as $item)
                                <tr>
                                    <td>{{ $item['nama_produk'] }}</td>
                                    <td>Rp{{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('customer.keranjang.update', $item['id']) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" class="form-control form-control-sm">
                                            <button type="submit" class="btn btn-sm btn-outline-dark">Ubah</button>
                                        </form>
                                    </td>
                                    <td>Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('customer.keranjang.hapus', $item['id']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <h5 class="mb-0">Total: <span class="fw-bold">Rp{{ number_format($total, 0, ',', '.') }}</span></h5>
                        <form action="{{ route('customer.checkout') }}" method="POST" onsubmit="return confirm('Proses checkout sekarang?')">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg">Checkout Sekarang</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection