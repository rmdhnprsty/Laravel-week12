<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // 1. MENAMPILKAN TABEL
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // 2. MENAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('products.create');
    }

    // 3. MENYIMPAN DATA BARU (STORE)
    public function store(Request $request)
    {
        // Validasi input (Termasuk Toko & Stok)
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'toko' => 'required',         // <--- Baru
            'stok' => 'required|numeric', // <--- Baru
            'description' => 'required'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    // 4. MENAMPILKAN FORM EDIT (Bawa data lama)
    public function edit($id)
    {
        // Cari barang berdasarkan ID
        $product = Product::findOrFail($id);
        
        // Tampilkan view edit sambil kirim datanya
        return view('products.edit', compact('product'));
    }

    // 5. MENYIMPAN PERUBAHAN (UPDATE)
    public function update(Request $request, $id)
    {
        // Validasi input (Termasuk Toko & Stok)
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'toko' => 'required',         // <--- Baru
            'stok' => 'required|numeric', // <--- Baru
            'description' => 'required'
        ]);

        // Cari barang dan update datanya
        $product = Product::findOrFail($id);
        $product->update($request->all());

        // Kembali ke tabel
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diupdate!');
    }

    // 6. MENGHAPUS DATA (DESTROY)
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Data berhasil dihapus!');
    }

    // 7. HALAMAN DASHBOARD (Tampilan Kotak-Kotak)
    public function dashboard()
    {
        $products = Product::all();
        return view('products.dashboard', compact('products'));
    }
}