<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Product; 

class TransaksiController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nama_pelanggan' => 'required|string|max:255',
        'nomor_meja'     => 'nullable|string|max:10',
    ]);

    $keranjang = session()->get('keranjang', []);

    if (empty($keranjang)) {
        return redirect()->back()->with('error', 'Keranjang masih kosong.');
    }

    foreach ($keranjang as $id => $item) {
        Pesanan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nomor_meja'     => $request->nomor_meja,
            'menu'           => $item['nama'],
            'jumlah'         => $item['qty'],
            'total'          => $item['harga'] * $item['qty'],
            'status'         => 'pending',
        ]);
    }
    session()->forget('keranjang');

    return redirect()->route('menu.index')->with('success', 'Pesanan berhasil dibuat!');
}

}
