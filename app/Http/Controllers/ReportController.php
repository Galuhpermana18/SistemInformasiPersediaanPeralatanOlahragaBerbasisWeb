<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan stok gabungan berisi transaksi masuk dan keluar.
     */
    public function index(Request $request)
    {
        $query = StockTransaction::with(['product.category', 'user'])
            ->latest('transaction_date')
            ->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->get();

        return view('reports.index', [
            'transactions' => $transactions,
            'totalStockIn' => $transactions->where('type', 'in')->sum('quantity'),
            'totalStockOut' => $transactions->where('type', 'out')->sum('quantity'),
            'totalAvailableStock' => Product::sum('stock'),
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
        ]);
    }

    /**
     * Menampilkan laporan stok masuk dengan filter rentang tanggal.
     */
    public function stockIn(Request $request)
    {
        return $this->showReport($request, 'in', 'Laporan Stok Masuk', 'reports.stock-in', 'reports.stock-in');
    }

    /**
     * Menampilkan laporan stok keluar dengan filter rentang tanggal.
     */
    public function stockOut(Request $request)
    {
        return $this->showReport($request, 'out', 'Laporan Stok Keluar', 'reports.stock-out', 'reports.stock-out');
    }

    /**
     * Mengambil data laporan berdasarkan jenis transaksi stok.
     */
    private function showReport(Request $request, string $type, string $title, string $view, string $route)
    {
        $query = StockTransaction::with(['product.category', 'user'])
            ->where('type', $type)
            ->latest('transaction_date')
            ->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->get();
        $totalQuantity = $transactions->sum('quantity');
        $totalAvailableStock = Product::sum('stock');

        return view($view, [
            'transactions' => $transactions,
            'totalQuantity' => $totalQuantity,
            'totalAvailableStock' => $totalAvailableStock,
            'quantityLabel' => $type === 'in' ? 'Total Stok Masuk' : 'Total Stok Keluar',
            'quantityColumnLabel' => 'Jumlah Transaksi',
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'title' => $title,
            'route' => $route,
        ]);
    }
}
