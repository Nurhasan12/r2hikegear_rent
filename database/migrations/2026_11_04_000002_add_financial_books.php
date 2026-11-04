<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_keuangans', function (Blueprint $table) {
            $table->boolean('affects_profit')->default(true);
        });
        Schema::create('financial_book_notes', function (Blueprint $table) {
            $table->id();
            $table->string('month', 7)->unique();
            $table->text('note')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_book_notes');
        Schema::table('transaksi_keuangans', fn (Blueprint $table) => $table->dropColumn('affects_profit'));
    }
};
