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
        Schema::table('sewas', function (Blueprint $table) {
            $table->string('status_cuci', 20)->nullable()->after('status'); // proses_cuci, selesai_cuci
            $table->date('tgl_selesai_cuci')->nullable()->after('status_cuci');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            $table->dropColumn(['status_cuci', 'tgl_selesai_cuci']);
        });
    }
};
