@extends('layouts.app')
@section('content')
<div class="card border-success shadow-sm">
    <div class="card-header bg-custom-green text-white fw-bold">Edit Produk: {{ $product->nama }}</div>
    <div class="card-body">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama" value="{{ $product->nama }}" class="form-control border-success" required>
            </div>
            <div class="mb-3">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" class="form-control border-success" rows="4" required>{{ $product->deskripsi }}</textarea>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ $product->stok }}" class="form-control border-success" required>
            </div>
            <div class="mb-3">
                <label>Gambar Produk (Biarkan kosong jika tidak ingin diganti)</label><br>
                <img src="{{ asset('images/'.$product->gambar) }}" width="100" class="mb-2 img-thumbnail">
                <input type="file" name="gambar" class="form-control border-success" accept="image/*">
            </div>
            <button type="submit" class="btn btn-custom-green">Update Produk</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection