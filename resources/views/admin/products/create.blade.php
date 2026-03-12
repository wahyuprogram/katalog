@extends('layouts.app')
@section('content')
<div class="card border-success shadow-sm">
    <div class="card-header bg-custom-green text-white fw-bold">Tambah Produk Baru</div>
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control border-success" required>
            </div>
            <div class="mb-3">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" class="form-control border-success" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control border-success" required>
            </div>
            <div class="mb-3">
                <label>Upload Gambar</label>
                <input type="file" name="gambar" class="form-control border-success" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-custom-green">Simpan Produk</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection