<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function tambah(Request $request, $id)
    {
        $produk = Product::findOrFail($id);

        $keranjang = session()->get('keranjang', []);

        // Jika produk sudah ada di keranjang
        if (isset($keranjang[$id])) {
            // Cek apakah qty sudah mencapai stok produk
            if ($keranjang[$id]['qty'] >= $produk->stok) {
                return redirect()->back()->with('error', 'Jumlah produk melebihi stok tersedia.');
            }
            $keranjang[$id]['qty']++;
            // Kurangi stok di DB 1
            $produk->stok--;
            $produk->save();
        } else {
            // Jika stok produk 0, tidak bisa tambah
            if ($produk->stok < 1) {
                return redirect()->back()->with('error', 'Stok produk habis.');
            }
            $keranjang[$id] = [
                "nama" => $produk->nama,
                "harga" => $produk->harga,
                "qty" => 1,
                "gambar" => $produk->gambar,
            ];
            // Kurangi stok di DB 1
            $produk->stok--;
            $produk->save();
        }

        session()->put('keranjang', $keranjang);

        return redirect()->back()->with('success', $produk->nama . ' berhasil ditambahkan ke keranjang!');
    }

    public function kurangi(Request $request, $id)
    {
        $keranjang = session()->get('keranjang', []);

        if (!isset($keranjang[$id])) {
            return redirect()->back()->with('error', 'Produk tidak ada di keranjang.');
        }

        // Kurangi qty
        if ($keranjang[$id]['qty'] > 1) {
            $keranjang[$id]['qty']--;

            // Tambah stok di DB 1
            $produk = Product::findOrFail($id);
            $produk->stok++;
            $produk->save();
        } else {
            // Jika qty 1, hapus produk dari keranjang
            unset($keranjang[$id]);

            // Tambah stok di DB 1
            $produk = Product::findOrFail($id);
            $produk->stok++;
            $produk->save();
        }

        session()->put('keranjang', $keranjang);

        return redirect()->back()->with('success', 'Produk berhasil dikurangi.');
    }

    public function hapus(Request $request, $id)
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            // Tambah stok produk sesuai qty yang dihapus
            $produk = Product::findOrFail($id);
            $produk->stok += $keranjang[$id]['qty'];
            $produk->save();

            unset($keranjang[$id]);

            session()->put('keranjang', $keranjang);
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        return view('keranjang.index', compact('keranjang'));
    }
}
