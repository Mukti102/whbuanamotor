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
            if(Schema::hasColumn('stock_ins','supplier_id')){
                $table->dropColumn('supplier_name');
                return;
            }
            $table->dropColumn('supplier_name');
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_ins', function (Blueprint $table) {
            // Hapus foreign key dan kolom supplier_id
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');

            // Kembalikan kolom supplier_name
            $table->string('supplier_name')->nullable();
        });
    }
};
