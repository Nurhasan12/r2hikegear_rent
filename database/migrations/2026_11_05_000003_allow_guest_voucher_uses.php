<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voucher_uses', function (Blueprint $table) {
            $table->unsignedBigInteger('member_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('voucher_uses')->whereNull('member_id')->exists()) {
            throw new RuntimeException('Riwayat voucher nonmember harus dipertahankan; kolom member_id tidak dapat diwajibkan kembali.');
        }
        Schema::table('voucher_uses', function (Blueprint $table) {
            $table->unsignedBigInteger('member_id')->nullable(false)->change();
        });
    }
};
