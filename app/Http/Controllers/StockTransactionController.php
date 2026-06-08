<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockTransactionController extends Controller
{
    /**
     * Menampilkan riwayat transaksi stok dan form input stok masuk/keluar.
     */
    public function index()
    {
        $products = Product::with('category')->orderBy('name')->get();
        $transactions = StockTransaction::with(['product.category', 'user'])->latest('transaction_date')->latest()->get();

        return view('stock.index', compact('products', 'transactions'));
    }

    /**
     * Menyimpan transaksi stok dan memperbarui stok akhir produk secara otomatis.
     */
    public function store(Request $request)
    {
        // Validasi input dari form transaksi sebelum diproses ke database.
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', Rule::in(['in', 'out'])],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
        ]);

        // Mengambil stok produk saat ini untuk pengecekan awal.
        $currentProduct = Product::findOrFail($validated['product_id']);

        // Logic validasi stok keluar: jumlah keluar tidak boleh melebihi stok tersedia.
        if ($validated['type'] === 'out' && $validated['quantity'] > $currentProduct->stock) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi. Jumlah keluar melebihi stok tersedia.');
        }

        try {
            // Transaction memastikan update stok dan simpan riwayat berhasil bersama-sama.
            DB::transaction(function () use ($validated) {
                // Lock data produk agar stok tidak bentrok saat ada transaksi bersamaan (saat update stok produk dan simpan riwayat transaksi).
                $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

                // Pengecekan ulang di dalam transaction untuk mencegah stok minus.
                if ($validated['type'] === 'out' && $validated['quantity'] > $product->stock) {
                    throw new \RuntimeException('Stok tidak mencukupi. Jumlah keluar melebihi stok tersedia.');
                }

                // Menyimpan stok awal sebelum transaksi dilakukan.
                $stockBefore = $product->stock;

                // Logic perhitungan stok akhir: stok masuk menambah, stok keluar mengurangi.
                $stockAfter = $validated['type'] === 'in'
                    ? $stockBefore + $validated['quantity']
                    : $stockBefore - $validated['quantity'];

                // Memperbarui stok produk sesuai hasil transaksi (menjadi stok akhir).
                $product->stock = $stockAfter;
                $product->save();

                // Menyimpan riwayat transaksi lengkap dengan user, stok awal, dan stok akhir.
                StockTransaction::create($validated + [
                    'user_id' => auth()->id(),
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                ]);
            });
        } catch (\RuntimeException $exception) {
            // Jika validasi di dalam transaction gagal, kembalikan user dengan pesan error.
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('stock.index')->with('success', 'Transaksi stok berhasil disimpan.');
    }
}
