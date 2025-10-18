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
        // Hapus kolom jika ada
        if (Schema::hasColumn('suppliers', 'phone')) {
            Schema::table('suppliers', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }

        if (Schema::hasColumn('suppliers', 'address')) {
            Schema::table('suppliers', function (Blueprint $table) {
                $table->dropColumn('address');
            });
        }

        // Tambahkan kolom baru jika belum ada
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'code')) {
                $table->string('code')->unique();
            }
            if (!Schema::hasColumn('suppliers', 'category')) {
                $table->string('category');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback
        if (Schema::hasColumn('suppliers', 'code') || Schema::hasColumn('suppliers', 'category')) {
            Schema::table('suppliers', function (Blueprint $table) {
                if (!Schema::hasColumn('suppliers', 'phone')) {
                    $table->string('phone')->nullable();
                }
                if (!Schema::hasColumn('suppliers', 'address')) {
                    $table->text('address')->nullable();
                }
                if (Schema::hasColumn('suppliers', 'code')) {
                    $table->dropColumn('code');
                }
                if (Schema::hasColumn('suppliers', 'category')) {
                    $table->dropColumn('category');
                }
            });
        }
    }
};
