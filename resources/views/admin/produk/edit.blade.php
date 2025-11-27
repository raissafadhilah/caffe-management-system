@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Produk</h2>

   <form action="{{ route('produk.update', ['product' => $produk->id]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama" class="form-control" value="{{ $produk->nama }}" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}" required>
    </div>
    <div class="mb-3">
        <label>Gambar Lama</label><br>
        <img src="{{ asset('storage/' . $produk->gambar) }}" width="100" class="mb-2">
        <input type="file" name="gambar" class="form-control">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
    </div>
    
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
