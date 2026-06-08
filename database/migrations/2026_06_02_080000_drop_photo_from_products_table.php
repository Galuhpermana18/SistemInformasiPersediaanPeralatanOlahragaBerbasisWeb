<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menghapus kolom foto dari tabel produk.
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'photo')) {
                $table->dropColumn('photo');
            }
        });
    }

    /**
     * Mengembalikan kolom foto jika migrasi di-rollback.
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'photo')) {
                $table->string('photo')->nullable()->after('name');
            }
        });
    }
};
