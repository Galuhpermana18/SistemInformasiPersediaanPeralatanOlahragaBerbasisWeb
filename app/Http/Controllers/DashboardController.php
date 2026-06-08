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
            'totalProducts' => Product::count(),
            'totalStockIn' => StockTransaction::where('type', 'in')->sum('quantity'),
            'totalStockOut' => StockTransaction::where('type', 'out')->sum('quantity'),
            'lowStocks' => Product::with('category')->where('stock', '<', 10)->orderBy('stock')->limit(8)->get(),
            'highStocks' => Product::with('category')->orderByDesc('stock')->limit(8)->get(),
            'latestStockOut' => StockTransaction::with(['product.category', 'user'])
                ->where('type', 'out')
                ->latest('transaction_date')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
