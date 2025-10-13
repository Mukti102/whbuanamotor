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
        Schema::table('stock_outs', function (Blueprint $table) {
            if (Schema::hasColumn('stock_outs', 'total_items')) {
                $table->renameColumn('total_items', 'total_pcs');
            }
            if (Schema::hasColumn('stock_outs', 'final_price')) {
                $table->renameColumn('final_price', 'total_cly');
            }
            // remove column tax
            if (Schema::hasColumn('stock_outs', 'tax')) {
                $table->dropColumn('tax');
            }
            // remove column total_price
            if (Schema::hasColumn('stock_outs', 'total_price')) {
                $table->dropColumn('total_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            if (Schema::hasColumn('stock_outs', 'total_pcs')) {
                $table->renameColumn('total_pcs', 'total_items');
            }
            if (Schema::hasColumn('stock_outs', 'total_cly')) {
                $table->renameColumn('total_cly', 'final_price');
            }
            if (!Schema::hasColumn('stock_outs', 'tax')) {
                $table->decimal('tax', 10, 2)->after('total_items')->default(0);
            }
            if (!Schema::hasColumn('stock_outs', 'total_price')) {
                $table->decimal('total_price', 10, 2)->after('tax')->default(0);
            }
        });
    }
};
