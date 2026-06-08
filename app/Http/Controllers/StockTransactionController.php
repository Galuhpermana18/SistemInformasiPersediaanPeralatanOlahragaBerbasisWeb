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
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', Rule::in(['in', 'out'])],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
        ]);

        $currentProduct = Product::findOrFail($validated['product_id']);

        if ($validated['type'] === 'out' && $validated['quantity'] > $currentProduct->stock) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi. Jumlah keluar melebihi stok tersedia.');
        }

        try {
            DB::transaction(function () use ($validated) {
                $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

                if ($validated['type'] === 'out' && $validated['quantity'] > $product->stock) {
                    throw new \RuntimeException('Stok tidak mencukupi. Jumlah keluar melebihi stok tersedia.');
                }

                $stockBefore = $product->stock;
                $stockAfter = $validated['type'] === 'in'
                    ? $stockBefore + $validated['quantity']
                    : $stockBefore - $validated['quantity'];

                $product->stock = $stockAfter;
                $product->save();

                StockTransaction::create($validated + [
                    'user_id' => auth()->id(),
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('stock.index')->with('success', 'Transaksi stok berhasil disimpan.');
    }
}
