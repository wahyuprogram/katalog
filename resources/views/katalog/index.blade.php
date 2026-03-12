@extends('layouts.app')
@section('content')
<h3 class="text-custom-green mb-4 fw-bold">Daftar Katalog Produk</h3>
<div class="row">
    @forelse($products as $p)
    <div class="col-md-3 mb-4">
        <div class="card h-100 border-success shadow-sm">
            <img src="{{ asset('images/'.$p->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold text-custom-green">{{ $p->nama }}</h5>
                
                <p class="card-text small mb-2 text-secondary">
                    {{ \Illuminate\Support\Str::limit($p->deskripsi, 60, '...') }}
                </p>
                
                <p class="card-text text-muted mb-3 fw-bold">Stok: {{ $p->stok }}</p>
                <a href="{{ route('katalog.show', $p->id) }}" class="btn btn-custom-green mt-auto">Detail & Komentar</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="alert alert-warning">Belum ada data produk.</div></div>
    @endforelse
</div>
@endsection