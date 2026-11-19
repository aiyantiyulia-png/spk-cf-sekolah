<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criterion_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criterion_id')->constrained()->cascadeOnDelete();
            $table->string('label');       // "80 - 100", "Sangat Berminat"
            $table->decimal('min_value', 8, 2)->nullable(); // batas bawah (kalau angka)
            $table->decimal('max_value', 8, 2)->nullable(); // batas atas (kalau angka)
            $table->integer('order')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criterion_values');
    }
};