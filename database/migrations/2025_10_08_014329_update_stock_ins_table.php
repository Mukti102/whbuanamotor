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
        Schema::table('stock_ins', function (Blueprint $table) {
            // Hapus foreign key dulu sebelum drop kolom
            if (Schema::hasColumn('stock_ins', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            }

            if (Schema::hasColumn('stock_ins', 'quantity')) {
                $table->dropColumn('quantity');
            }

            if (Schema::hasColumn('stock_ins', 'source')) {
                $table->dropColumn('source');
            }

            if (!Schema::hasColumn('stock_ins', 'costumer_name')) {
                $table->string('costumer_name')->after('date');
            }

            if (!Schema::hasColumn('stock_ins', 'tax')) {
                $table->decimal('tax', 10, 2)->after('costumer_name')->default(0);
            }

            if (!Schema::hasColumn('stock_ins', 'total_items')) {
                $table->integer('total_items')->after('tax')->default(0);
            }

            if (!Schema::hasColumn('stock_ins', 'total_price')) {
                $table->decimal('total_price', 10, 2)->after('total_items')->default(0);
            }

            if (!Schema::hasColumn('stock_ins', 'discount')) {
                $table->decimal('discount', 10, 2)->after('total_price')->default(0);
            }

            if (!Schema::hasColumn('stock_ins', 'final_price')) {
                $table->decimal('final_price', 10, 2)->after('discount')->default(0);
            }
            $table->text('note')->nullable()->change();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_ins', function (Blueprint $table) {
            $table->integer('quantity')->after('date');
            $table->text('source')->nullable()->after('quantity');
            $table->foreignId('product_id')->constrained()->onDelete('cascade')->after('id');
            // revert any other changes here
            $table->dropColumn('costumer_name');
            $table->dropColumn('tax');
            $table->dropColumn('total_items');
            $table->dropColumn('total_price');
            $table->dropColumn('discount');
            $table->dropColumn('final_price');
            $table->text('note')->nullable()->change();
        });
    }
};
