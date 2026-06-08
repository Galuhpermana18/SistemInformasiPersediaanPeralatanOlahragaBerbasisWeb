<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kode kategori dan nomor produk untuk pembentukan kode produk otomatis.
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'code')) {
                $table->string('code', 3)->nullable()->after('id');
            }
        });

        $categoryCodes = [
            'Sepakbola' => 'SPK',
            'Basket' => 'BSK',
            'Badminton' => 'BDM',
            'Atletik' => 'ATL',
            'Fitness' => 'FTN',
            'Renang' => 'RNG',
            'Voli' => 'VOL',
            'Tenis' => 'TNS',
            'Tenis Meja' => 'TMJ',
        ];

        foreach ($categoryCodes as $name => $code) {
            DB::table('categories')->where('name', $name)->update(['code' => $code]);
        }

        $usedCodes = DB::table('categories')
            ->whereNotNull('code')
            ->pluck('code')
            ->all();

        DB::table('categories')
            ->whereNull('code')
            ->orderBy('id')
            ->get()
            ->each(function ($category) use (&$usedCodes) {
                $baseCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $category->name), 0, 3));
                $baseCode = str_pad($baseCode ?: 'KTG', 3, 'X');
                $code = $baseCode;
                $counter = 0;

                while (in_array($code, $usedCodes, true)) {
                    $code = substr($baseCode, 0, 2).chr(65 + ($counter % 26));
                    $counter++;
                }

                $usedCodes[] = $code;
                DB::table('categories')->where('id', $category->id)->update(['code' => $code]);
            });

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'product_number')) {
                $table->string('product_number', 3)->nullable()->after('code');
            }
        });

        DB::table('products')->orderBy('id')->get()->each(function ($product) {
            $number = substr((string) $product->code, -3);

            DB::table('products')
                ->where('id', $product->id)
                ->update(['product_number' => preg_match('/^\d{3}$/', $number) ? $number : str_pad((string) $product->id, 3, '0', STR_PAD_LEFT)]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->unique('code');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unique(['category_id', 'product_number']);
        });

        DB::statement('ALTER TABLE categories MODIFY code VARCHAR(3) NOT NULL');
        DB::statement('ALTER TABLE products MODIFY product_number VARCHAR(3) NOT NULL');
    }

    /**
     * Mengembalikan struktur sebelum kode kategori dan nomor produk ditambahkan.
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['category_id', 'product_number']);
            $table->dropColumn('product_number');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn('code');
        });
    }
};
