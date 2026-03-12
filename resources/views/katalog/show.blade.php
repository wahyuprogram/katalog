@extends('layouts.app')
@section('content')
<div class="card border-success shadow-sm mb-4">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="{{ asset('images/'.$product->gambar) }}" class="img-fluid rounded-start w-100" style="object-fit:cover;">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h2 class="text-custom-green fw-bold">{{ $product->nama }}</h2>
                <span class="badge bg-success mb-3">Sisa Stok: {{ $product->stok }}</span>
                <p style="white-space: pre-line;">{{ $product->deskripsi }}</p>
                <a href="/" class="btn btn-outline-success">Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</div>

{{-- Bagian Komentar --}}
<div class="card border-success shadow-sm">
    <div class="card-header bg-custom-green text-white fw-bold">Kolom Komentar</div>
    <div class="card-body">
        @foreach($product->comments as $komentar)
            <div class="mb-3 p-3 border border-success rounded bg-light">
                <strong>{{ $komentar->user->name }}</strong> 
                <span class="badge {{ $komentar->user->role == 'admin' ? 'bg-danger' : 'bg-primary' }}">{{ ucfirst($komentar->user->role) }}</span>
                <p class="mb-2 mt-1">{{ $komentar->komentar }}</p>

                @if(auth()->check() && auth()->user()->role == 'admin')
                    <form action="{{ route('komentar.store', $product->id) }}" method="POST" class="d-flex mt-2">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $komentar->id }}">
                        <input type="text" name="komentar" class="form-control form-control-sm me-2 border-success" placeholder="Balas sebagai admin..." required>
                        <button type="submit" class="btn btn-sm btn-custom-green">Balas</button>
                    </form>
                @endif

                @foreach($komentar->replies as $balasan)
                    <div class="mt-3 ms-4 p-2 bg-white border-start border-success border-4 shadow-sm">
                        <strong>{{ $balasan->user->name }}</strong> <span class="badge bg-danger">Admin</span>
                        <p class="mb-0 mt-1">{{ $balasan->komentar }}</p>
                    </div>
                @endforeach
            </div>
        @endforeach

        @auth
            <hr class="text-success">
            <form action="{{ route('komentar.store', $product->id) }}" method="POST" class="mt-3">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold text-custom-green">Tinggalkan Komentar</label>
                    <textarea name="komentar" class="form-control border-success" rows="3" required placeholder="Tulis pertanyaan atau review produk..."></textarea>
                </div>
                <button type="submit" class="btn btn-custom-green">Kirim Komentar</button>
            </form>
        @else
            <div class="alert alert-success mt-3">Silakan <a href="{{ route('login') }}" class="fw-bold text-success">Login</a> terlebih dahulu untuk berkomentar.</div>
        @endauth
    </div>
</div>
@endsection