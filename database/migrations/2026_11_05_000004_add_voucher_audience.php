<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->string('audience', 16)->default('members')->index();
        });
        DB::table('vouchers')->whereNotNull('member_id')->update(['audience' => 'personal']);
        // Preserve vouchers already accepted for a nonmember rental.
        DB::table('vouchers')->whereNull('member_id')->whereExists(function ($query) {
            $query->selectRaw('1')->from('voucher_uses')->whereColumn('voucher_uses.voucher_id', 'vouchers.id')->whereNull('voucher_uses.member_id');
        })->update(['audience' => 'general']);
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropIndex(['audience']);
            $table->dropColumn('audience');
        });
    }
};
