@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="container mb-4 d-flex justify-content-between align-items-center">
    <h2 class="m-0">Daftar Produk</h2>
    <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm px-3" 
            onclick="return confirm('Anda yakin ingin logout?')">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </button>
    </form>
</div>

<div class="container">
    <a href="{{ route('produk.create') }}" class="btn btn-success mb-3">+ Tambah Produk</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $index => $produk)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $produk->nama }}</td>
                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                <td>{{ $produk->stok }}</td>
                <td>
                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
