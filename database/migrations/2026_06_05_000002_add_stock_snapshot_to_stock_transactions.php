<?php

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan stok awal dan stok akhir pada setiap transaksi stok.
     */
    public function up()
    {
        Schema::table('stock_transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('stock_transactions', 'stock_before')) {
                $table->unsignedInteger('stock_before')->nullable()->after('quantity');
            }

            if (! Schema::hasColumn('stock_transactions', 'stock_after')) {
                $table->unsignedInteger('stock_after')->nullable()->after('stock_before');
            }
        });

        Product::with(['stockTransactions' => function ($query) {
            $query->orderByDesc('transaction_date')->orderByDesc('id');
        }])->get()->each(function ($product) {
            $runningStock = $product->stock;

            $product->stockTransactions->each(function ($transaction) use (&$runningStock) {
                $stockAfter = $runningStock;
                $stockBefore = $transaction->type === 'in'
                    ? max(0, $stockAfter - $transaction->quantity)
                    : $stockAfter + $transaction->quantity;

                DB::table('stock_transactions')
                    ->where('id', $transaction->id)
                    ->update([
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                    ]);

                $runningStock = $stockBefore;
            });
        });

        DB::table('stock_transactions')
            ->whereNull('stock_before')
            ->update(['stock_before' => 0]);

        DB::table('stock_transactions')
            ->whereNull('stock_after')
            ->update(['stock_after' => 0]);

        DB::statement('ALTER TABLE stock_transactions MODIFY stock_before INT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE stock_transactions MODIFY stock_after INT UNSIGNED NOT NULL');
    }

    /**
     * Menghapus stok awal dan stok akhir dari transaksi stok.
     */
    public function down()
    {
        Schema::table('stock_transactions', function (Blueprint $table) {
            $table->dropColumn(['stock_before', 'stock_after']);
        });
    }
};
