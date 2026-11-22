<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            $table->dateTime('tgl_selesai_cuci')->nullable()->change();
        });

        DB::table('sewas')->where('status_cuci', 'proses_cuci')
            ->whereNotNull('tgl_dikembalikan')->orderBy('id')->chunkById(200, function ($rentals) {
                foreach ($rentals as $rental) {
                    $returned = Carbon::parse($rental->tgl_dikembalikan)->toDateString().' '.($rental->jam_dikembalikan ?: '12:00');
                    DB::table('sewas')->where('id', $rental->id)->update([
                        'tgl_selesai_cuci' => Carbon::parse($returned)->addHours(24)->toDateTimeString(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            $table->date('tgl_selesai_cuci')->nullable()->change();
        });
    }
};
