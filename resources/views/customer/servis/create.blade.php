@extends('layouts.customer')

@section('title', 'Ajukan Servis Laptop')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h3 class="fw-bold mb-4">Form Pengajuan Servis Laptop</h3>

        <div class="card col-md-7 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('customer.servis.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="merk_laptop" class="form-label">Merek dan Tipe Laptop</label>
                        <input type="text" name="merk_laptop" id="merk_laptop" class="form-control @error('merk_laptop') is-invalid @enderror" value="{{ old('merk_laptop') }}" placeholder="Contoh: ASUS VivoBook 14 / Lenovo ThinkPad" required>
                        @error('merk_laptop') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="keluhan" class="form-label">Keluhan Kerusakan</label>
                        <textarea name="keluhan" id="keluhan" rows="4" class="form-control @error('keluhan') is-invalid @enderror" placeholder="jelasin keluhanya disini yaa" required>{{ old('keluhan') }}</textarea>
                        @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <a href="{{ route('customer.servis.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-dark">Kirim Pengajuan</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection