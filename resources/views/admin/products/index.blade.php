@extends('layouts.app')

@section('content')
<div class="card border-success shadow-sm">
    <div class="card-header bg-custom-green text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Kelola Data Produk</h5>
        <a href="{{ route('products.create') }}" class="btn btn-sm btn-light text-custom-green fw-bold">+ Tambah Produk</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th width="10%">Gambar</th>
                        <th width="20%">Nama Produk</th>
                        <th width="40%">Deskripsi</th> <th width="10%">Stok</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td class="text-center">
                            <img src="{{ asset('images/'.$p->gambar) }}" class="img-thumbnail" style="max-width: 80px; height: auto;">
                        </td>
                        <td class="fw-bold">{{ $p->nama }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($p->deskripsi, 70, '...') }}</td>
                        <td class="text-center">{{ $p->stok }}</td>
                        <td class="text-center">
                            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection