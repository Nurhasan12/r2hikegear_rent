<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->unique()->constrained('sewas')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('title', 120);
            $table->text('description');
            $table->unsignedTinyInteger('rating');
            $table->json('items');
            $table->date('rented_on');
            $table->date('returned_on');
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
