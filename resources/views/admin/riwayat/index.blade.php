@extends('layouts.admin')

@section('title', 'Riwayat Pemesanan')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <!-- Judul -->
                    <h3 class="fw-bold text-primary mb-4">Riwayat Pemesanan</h3>

                    <!-- Tabel -->
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Menu Dipesan</th>
                                    <th>Jumlah Item</th>
                                    <th>Total Harga</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat as $group)
                                    @php
                                        $first = $group->first();
                                        $menusWithJumlah = $group->map(function($item) {
                                            return '• ' . $item->menu . ' (x' . $item->jumlah . ')';
                                        })->implode('<br>');
                                        $totalKeseluruhan = $group->sum('total');
                                        $jumlahItem = $group->sum('jumlah');
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $first->nama_pelanggan }}</td>
                                        <td>{!! $menusWithJumlah !!}</td>
                                        <td>{{ $jumlahItem }}</td>
                                        <td class="fw-bold text-success">
                                            Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
                                        </td>
                                        <td>{{ $first->updated_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Tidak ada riwayat pesanan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- End Tabel -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
