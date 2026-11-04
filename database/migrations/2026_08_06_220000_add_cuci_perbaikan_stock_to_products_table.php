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
            if (! Schema::hasColumn('products', 'stock_cuci')) {
                $table->integer('stock_cuci')->default(0)->after('stock_tersedia');
            }
            if (! Schema::hasColumn('products', 'stock_perbaikan')) {
                $table->integer('stock_perbaikan')->default(0)->after('stock_cuci');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock_cuci', 'stock_perbaikan']);
        });
    }
};
