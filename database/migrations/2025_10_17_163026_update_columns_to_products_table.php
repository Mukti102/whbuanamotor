<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Hapus foreign key terlebih dahulu jika ada
            if (Schema::hasColumn('products', 'category_id')) {
                // Cek apakah constraint foreign key ada sebelum menghapus
                $foreignKeys = DB::select('SHOW CREATE TABLE products');
                $hasForeign = str_contains(json_encode($foreignKeys), 'products_category_id_foreign');

                if ($hasForeign) {
                    $table->dropForeign(['category_id']);
                }

                $table->dropColumn('category_id');
            }

            // Hapus kolom lain jika ada
            foreach (['code', 'name', 'stock', 'unit'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }

            // Tambahkan kolom supplier jika belum ada
            if (!Schema::hasColumn('products', 'supplier')) {
                $table->string('supplier', 100)->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'supplier')) {
                $table->dropColumn('supplier');
            }

            // Kembalikan kolom yang dihapus
            if (!Schema::hasColumn('products', 'code')) {
                $table->string('code')->nullable();
            }
            if (!Schema::hasColumn('products', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('products', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
            }
            if (!Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->default(0);
            }
            if (!Schema::hasColumn('products', 'unit')) {
                $table->string('unit', 50)->nullable();
            }

            // Tambahkan kembali foreign key
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }
};
