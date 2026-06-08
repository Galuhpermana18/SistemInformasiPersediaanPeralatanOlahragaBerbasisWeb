<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan persediaan pada dashboard utama.
     */
    public function index()
    {
        return view('dashboard', [
            // Menghitung total produk yang terdaftar.
            'totalProducts' => Product::count(),

            // Menghitung total jumlah barang dari seluruh transaksi stok masuk.
            'totalStockIn' => StockTransaction::where('type', 'in')->sum('quantity'),

            // Menghitung total jumlah barang dari seluruh transaksi stok keluar.
            'totalStockOut' => StockTransaction::where('type', 'out')->sum('quantity'),

            // Mengambil produk stok rendah, yaitu stok kurang dari 10.
            'lowStocks' => Product::with('category')->where('stock', '<', 10)->orderBy('stock')->limit(8)->get(),

            // Mengambil produk dengan stok tertinggi untuk ditampilkan pada dashboard.
            'highStocks' => Product::with('category')->orderByDesc('stock')->limit(8)->get(),

            // Mengambil 5 transaksi stok keluar terbaru untuk ringkasan dashboard.
            'latestStockOut' => StockTransaction::with(['product.category', 'user'])
                ->where('type', 'out')
                ->latest('transaction_date')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
