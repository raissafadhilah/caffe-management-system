<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ProductController extends Controller
{
        public function index(Request $request)
    {
        $query = $request->input('search');

        if ($query) {
            $produks = Product::where('nama', 'like', "%$query%")
                ->orWhere('deskripsi', 'like', "%$query%")
                ->get();
        } else {
            $produks = Product::all();
        }

        return view('menu.index', compact('produks'));
    }
    public function search(Request $request)
    {
        $query = $request->input('search');

        $produks = Product::where('nama', 'like', "%$query%")
            ->orWhere('deskripsi', 'like', "%$query%")
            ->get();

        return response()->json($produks);
    }


    public function adminIndex()
    {
        $produks = Product::all();
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        Product::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $gambarPath,
            'slug' => Str::slug($request->nama) . '-' . uniqid(),
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function show(Product $product)
    {
        return view('menu.show', compact('product'));
    }

   public function edit(Product $product)
{
    return view('admin.produk.edit', ['produk' => $product]);
}


    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }

            $gambarPath = $request->file('gambar')->store('produk', 'public');
            $product->gambar = $gambarPath;
            $product->save();
        }

        $product->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'slug' => Str::slug($request->nama) . '-' . uniqid(),
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Product $product)
    {
        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
