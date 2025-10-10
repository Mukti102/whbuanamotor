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
        Schema::table('products', function (Blueprint $table) {
            $table->enum('unit', ['kg', 'pcs', 'box'])->nullable()->change();
            $table->integer('stock_pcs')->default(0)->after('category_id')->default(0);
            $table->integer('stock_cly')->default(0)->after('stock_pcs')->default(0);
            $table->decimal('price', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('unit', ['kg', 'pcs', 'box'])->after('category_id');
            $table->dropColumn('stock_pcs');
            $table->dropColumn('stock_cly');
            $table->decimal('price', 10, 2)->after('stock');
        });
    }
};
