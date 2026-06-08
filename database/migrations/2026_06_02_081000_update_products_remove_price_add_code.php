<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kode produk dan menghapus kolom harga.
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'code')) {
                $table->string('code')->nullable()->after('category_id');
            }
        });

        DB::table('products')->orderBy('id')->get()->each(function ($product, $index) {
            if (empty($product->code)) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['code' => 'PRD-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)]);
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'price')) {
                $table->dropColumn('price');
            }
        });

        DB::statement('ALTER TABLE products MODIFY code VARCHAR(255) NOT NULL');

        Schema::table('products', function (Blueprint $table) {
            $table->unique('code');
        });
    }

    /**
     * Mengembalikan kolom harga dan menghapus kode produk.
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 12, 2)->default(0)->after('name');
            }

            if (Schema::hasColumn('products', 'code')) {
                $table->dropUnique(['code']);
                $table->dropColumn('code');
            }
        });
    }
};
