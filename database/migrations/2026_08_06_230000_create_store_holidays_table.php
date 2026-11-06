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
        // Some existing installations created this structure before recording migrations.
        if (Schema::hasTable('store_holidays')) {
            return;
        }

        Schema::create('store_holidays', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(false);
            $table->date('tgl_mulai')->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_holidays');
    }
};
