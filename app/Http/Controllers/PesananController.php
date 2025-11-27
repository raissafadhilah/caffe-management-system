<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class PesananController extends Controller
{
    public function index()
{
    $pesanan = Pesanan::orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function ($item) {
            return $item->nama_pelanggan . '|' . $item->nomor_meja;
        });

    return view('admin.pesanan.index', compact('pesanan'));
}

    public function update(Request $request, $id)
{
    // Ambil pesanan yang dipilih
    $pesanan = Pesanan::findOrFail($id);

    // Update semua pesanan yang sama (nama & meja)
    Pesanan::where('nama_pelanggan', $pesanan->nama_pelanggan)
        ->where('nomor_meja', $pesanan->nomor_meja)
        ->update(['status' => $request->status]);

    return redirect()->route('admin.pesanan.index')->with('success', 'Status semua pesanan pelanggan diperbarui.');
}

}
