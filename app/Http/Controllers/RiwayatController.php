<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pesanan;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    public function index()
{
    $riwayat = Pesanan::where('status', 'selesai')
    ->orderBy('created_at', 'desc')
    ->get()
    ->groupBy(function ($item) {
        return $item->nama_pelanggan . '|' . $item->created_at->format('Y-m-d H:i:s');
    });


    return view('admin.riwayat.index', compact('riwayat'));
}

public function laporanHarian()
    {
            $laporan = Pesanan::select(
        DB::raw('DATE(created_at) as tanggal'),
        DB::raw('SUM(total) as total_pemasukan'),
        DB::raw('COUNT(id) as jumlah_transaksi')
    )
    ->where('status', 'selesai')
    ->groupBy(DB::raw('DATE(created_at)'))
    ->orderBy('tanggal', 'desc')
    ->get();



        return view('admin.laporan.harian', compact('laporan'));
    }
}
