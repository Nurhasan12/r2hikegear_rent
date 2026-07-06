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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->foreignId('katalog_id')->constrained('katalogs')->onDelete('cascade');
            $table->integer('stock')->default(0);
            $table->integer('stock_tersedia')->default(0);
            $table->integer('harga_sewa')->default(0);
            $table->string('status')->default('Tersedia'); // Tersedia, Perbaikan, Habis
            $table->text('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
