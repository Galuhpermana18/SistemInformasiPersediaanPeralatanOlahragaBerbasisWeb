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
        // Query dasar laporan gabungan: mengambil transaksi beserta produk, kategori, dan user.
        $query = StockTransaction::with(['product.category', 'user'])
            ->latest('transaction_date')
            ->latest();

        // Logic filter tanggal mulai: hanya menampilkan transaksi dari tanggal tersebut ke atas.
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        // Logic filter tanggal selesai: hanya menampilkan transaksi sampai tanggal tersebut.
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        // Menjalankan query setelah semua filter diterapkan.
        $transactions = $query->get();

        return view('reports.index', [
            'transactions' => $transactions,
            // Total stok masuk/keluar dihitung dari data transaksi yang sedang tampil.
            'totalStockIn' => $transactions->where('type', 'in')->sum('quantity'),
            'totalStockOut' => $transactions->where('type', 'out')->sum('quantity'),
            // Total stok tersedia diambil dari stok produk saat ini.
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
        // Query laporan khusus berdasarkan jenis transaksi: in untuk masuk, out untuk keluar.
        $query = StockTransaction::with(['product.category', 'user'])
            ->where('type', $type)
            ->latest('transaction_date')
            ->latest();

        // Logic filter tanggal mulai pada laporan khusus.
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        // Logic filter tanggal selesai pada laporan khusus.
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        // Mengambil data laporan setelah jenis transaksi dan filter tanggal diterapkan.
        $transactions = $query->get();

        // Menghitung total jumlah transaksi pada laporan yang sedang ditampilkan.
        $totalQuantity = $transactions->sum('quantity');

        // Menghitung total stok tersedia dari seluruh produk saat ini.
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
