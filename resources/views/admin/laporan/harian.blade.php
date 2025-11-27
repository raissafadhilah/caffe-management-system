@extends('layouts.admin')

@section('title', 'Laporan Pemasukan Harian')

@section('content')
<div class="container mt-5 mb-5">
    <div class="card card-elegant p-4">
        <h2 class="fw-bold mb-4" style="color:#6366f1;">Laporan Pemasukan Harian</h2>
        <div class="table-responsive">
            <table class="table table-elegant table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Pemasukan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporan as $i => $row)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y (l)') }}</td>
                            <td>{{ $row->jumlah_transaksi }}</td>
                            <td>Rp {{ number_format($row->total_pemasukan, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
