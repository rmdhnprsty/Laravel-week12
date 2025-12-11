<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <--- Wajib panggil Koki (Model)

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Pelayan minta semua data produk ke Koki
        $products = Product::all();

        // 2. Pelayan antar data ke Meja (View dashboard)
        // Pastikan nama filenya 'products.dashboard' (sesuai folder views/products/dashboard.blade.php)
        return view('products.dashboard', compact('products'));
    }
}