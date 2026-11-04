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
            if (! Schema::hasColumn('sewas', 'jam_sewa')) {
                $table->string('jam_sewa', 10)->default('12:00')->after('tgl_sewa');
            }
            if (! Schema::hasColumn('sewas', 'jam_kembali')) {
                $table->string('jam_kembali', 10)->default('12:00')->after('tgl_kembali');
            }
            if (! Schema::hasColumn('sewas', 'jam_diambil')) {
                $table->string('jam_diambil', 10)->nullable()->after('tgl_diambil');
            }
            if (! Schema::hasColumn('sewas', 'jam_dikembalikan')) {
                $table->string('jam_dikembalikan', 10)->nullable()->after('tgl_dikembalikan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            $table->dropColumn(['jam_sewa', 'jam_kembali', 'jam_diambil', 'jam_dikembalikan']);
        });
    }
};
