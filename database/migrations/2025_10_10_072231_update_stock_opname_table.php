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
        Schema::table('stock_opnames', function (Blueprint $table) {
            if (Schema::hasColumn('stock_opnames', 'difference')) {
                $table->dropColumn('difference');
            }

            if (Schema::hasColumn('stock_opnames', 'system_quantity')) {
                $table->dropColumn('system_quantity');
            }
            if (Schema::hasColumn('stock_opnames', 'actual_quantity')) {
                $table->dropColumn('actual_quantity');
            }

            if (!Schema::hasColumn('stock_opnames', 'system_qty_pcs')) {
                $table->integer('system_qty_pcs')->after('date')->default(0);
            }
            if (!Schema::hasColumn('stock_opnames', 'system_qty_cly')) {
                $table->integer('system_qty_cly')->after('system_qty_pcs')->default(0);
            }
            if (!Schema::hasColumn('stock_opnames', 'actual_qty_pcs')) {
                $table->integer('actual_qty_pcs')->after('system_qty_cly')->default(0);
            }
            if (!Schema::hasColumn('stock_opnames', 'actual_qty_cly')) {
                $table->integer('actual_qty_cly')->after('actual_qty_pcs')->default(0);
            }

            if (!Schema::hasColumn('stock_opnames', 'difference_pcs')) {
                $table->integer('difference_pcs')->virtualAs('actual_qty_pcs - system_qty_pcs')->after('actual_qty_pcs');
            }
            if (!Schema::hasColumn('stock_opnames', 'difference_cly')) {
                $table->integer('difference_cly')->virtualAs('actual_qty_cly - system_qty_cly')->after('difference_pcs');
            }
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            if (Schema::hasColumn('stock_opnames', 'difference_pcs')) {
                $table->dropColumn('difference_pcs');
            }
            if (Schema::hasColumn('stock_opnames', 'difference_cly')) {
                $table->dropColumn('difference_cly');
            }

            if (Schema::hasColumn('stock_opnames', 'actual_qty_pcs')) {
                $table->dropColumn('actual_qty_pcs');
            }
            if (Schema::hasColumn('stock_opnames', 'actual_qty_cly')) {
                $table->dropColumn('actual_qty_cly');
            }
            if (Schema::hasColumn('stock_opnames', 'system_qty_pcs')) {
                $table->dropColumn('system_qty_pcs');
            }
            if (Schema::hasColumn('stock_opnames', 'system_qty_cly')) {
                $table->dropColumn('system_qty_cly');
            }

            // 3. Tambah kembali kolom lama
            if (!Schema::hasColumn('stock_opnames', 'system_quantity')) {
                $table->integer('system_quantity')->after('date')->default(0);
            }
            if (!Schema::hasColumn('stock_opnames', 'actual_quantity')) {
                $table->integer('actual_quantity')->after('system_quantity')->default(0);
            }
            if (!Schema::hasColumn('stock_opnames', 'difference')) {
                $table->integer('difference')->virtualAs('actual_quantity - system_quantity')->after('actual_quantity');
            }
        });
    }
};
