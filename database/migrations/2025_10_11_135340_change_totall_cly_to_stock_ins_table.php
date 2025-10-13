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
            // ubahe dari decimal ke integer
            if (Schema::hasColumn('stock_ins', 'total_cly')) {
                $table->integer('total_cly')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_ins', function (Blueprint $table) {
            // kembalikan ke decimal
            if (Schema::hasColumn('stock_ins', 'total_cly')) {
                $table->decimal('total_cly', 10, 2)->change();
            }
        });
    }
};
