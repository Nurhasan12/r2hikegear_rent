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
        Schema::create('sewas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sewa')->unique();
            $table->string('nama_penyewa');
            $table->text('alamat');
            $table->string('no_wa');
            $table->string('instagram')->nullable();
            $table->string('jaminan'); // KTP, SIM, dsb.
            $table->date('tgl_sewa');
            $table->date('tgl_kembali');
            $table->integer('durasi_sewa'); // dalam Hari
            $table->string('cabang'); // Situbondo, Bondowoso
            $table->integer('total_harga')->default(0);
            $table->string('status')->default('pending'); // pending, booking, active, completed, cancelled
            $table->date('tgl_diambil')->nullable(); // Tanggal pengambilan barang aktual
            $table->string('nama_pengambil')->nullable(); // Nama orang yang mengambil barang aktual
            $table->date('tgl_dikembalikan')->nullable(); // Tanggal pengembalian aktual
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sewas');
    }
};
