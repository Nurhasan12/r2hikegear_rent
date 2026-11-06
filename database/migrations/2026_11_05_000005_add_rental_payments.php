<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            $table->unsignedBigInteger('paid_amount')->default(0);
        });
        Schema::create('rental_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->constrained('sewas')->restrictOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('method', 20);
            $table->string('notes', 1000)->nullable();
            $table->string('idempotency_key', 80)->unique();
            $table->timestamps();
        });
        DB::table('sewas')->whereNotNull('paid_at')->orderBy('id')->chunkById(200, function ($rentals) {
            foreach ($rentals as $rental) {
                DB::table('sewas')->where('id', $rental->id)->update(['paid_amount' => $rental->total_harga]);
                DB::table('rental_payments')->insert([
                    'sewa_id' => $rental->id, 'admin_id' => null,
                    'amount' => $rental->total_harga, 'method' => 'legacy',
                    'notes' => 'Pelunasan sebelum fitur DP; metode penerimaan belum dicatat.',
                    'idempotency_key' => 'legacy:'.$rental->id,
                    'created_at' => $rental->paid_at, 'updated_at' => $rental->paid_at,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_payments');
        Schema::table('sewas', fn (Blueprint $table) => $table->dropColumn('paid_amount'));
    }
};
