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
            if( Schema::hasColumn('stock_out_items', 'quantity')) {
                $table->renameColumn('quantity', 'stock_pcs');
            }
            if( Schema::hasColumn('stock_out_items', 'total_price')) {
                $table->renameColumn('total_price', 'stock_cly');
            }
            // ubah dari decimal ke integer
            if( Schema::hasColumn('stock_out_items', 'stock_cly')) {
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
            if( Schema::hasColumn('stock_out_items', 'stock_pcs')) {
                $table->renameColumn('stock_pcs', 'quantity');
            }
            if( Schema::hasColumn('stock_out_items', 'stock_cly')) {
                $table->renameColumn('stock_cly', 'total_price');
            }
            // kembalikan ke decimal
            if( Schema::hasColumn('stock_out_items', 'total_price')) {
                $table->decimal('total_price', 10, 2)->change();
            }
        });
    }
};
