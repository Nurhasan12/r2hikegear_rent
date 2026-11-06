<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            $table->unsignedBigInteger('late_fee')->default(0);
            $table->unsignedInteger('late_fee_hours')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            $table->dropColumn(['late_fee', 'late_fee_hours']);
        });
    }
};
