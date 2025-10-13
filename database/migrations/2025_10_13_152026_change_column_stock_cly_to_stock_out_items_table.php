<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_out_items', function (Blueprint $table) {
            if (Schema::hasColumn('stock_out_items', 'stock_cly')) {
                // ubah dari decimal ke integer
                $table->integer('stock_cly')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_out_items', function (Blueprint $table) {
            $table->decimal('stock_cly', 8, 2)->change(); // kembalikan ke tipe semula
        });
    }
};
