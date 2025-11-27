<?php

namespace App\Http\Controllers;

use App\Models\Pesanan; 
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nama_pelanggan' => 'required|string|max:255',
        'nomor_meja' => 'required|numeric',
    ]);

    $keranjang = session()->get('keranjang', []);

    if (empty($keranjang)) {
        return redirect()->route('keranjang.index')->with('error', 'Keranjang kosong.');
    }

    foreach ($keranjang as $id => $item) {
        \App\Models\Order::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nomor_meja'     => $request->nomor_meja,
            'menu'           => $item['nama'],
            'jumlah'         => $item['qty'],
            'total'          => $item['harga'] * $item['qty'],
            'status'         => 'pending',
        ]);
    }

    // Kosongkan keranjang
    session()->forget('keranjang');

    return redirect()->route('menu.index')->with('success', 'Pesanan berhasil dikirim ke admin.');
}


    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
