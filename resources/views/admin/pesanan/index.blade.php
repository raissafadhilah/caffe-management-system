@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="container mt-5 mb-5">
    <div class="card shadow-sm border-0 p-4">
        <h2 class="fw-bold mb-4 text-primary">
            <i class="bi bi-receipt-cutoff me-2"></i> Kelola Pesanan
        </h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Nomor Meja</th>
                        <th>Menu Dipesan</th>
                        <th>Jumlah Item</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan as $key => $group)
                        @php
                            $first = $group->first();
                            $totalJumlah = $group->sum(fn($item) => (int) $item->jumlah);
                            $totalHarga = $group->sum(fn($item) => (int) $item->total);
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $first->nama_pelanggan }}</td>
                            <td><span class="badge bg-dark">{{ $first->nomor_meja }}</span></td>
                            <td class="text-start">
                                <ul class="mb-0 ps-3">
                                    @foreach($group as $item)
                                        <li>{{ $item->menu }} <span class="text-muted">(x{{ $item->jumlah }})</span></li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>{{ $totalJumlah }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $first->status == 'pending' ? 'warning text-dark' : ($first->status == 'diproses' ? 'info text-dark' : 'success') }}">
                                    {{ ucfirst($first->status) }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.pesanan.update', $first->id) }}" method="POST" class="d-flex gap-2 justify-content-center">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm w-auto">
                                        <option value="pending" {{ $first->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="diproses" {{ $first->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $first->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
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
