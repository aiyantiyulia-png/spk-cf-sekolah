<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criterion_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');   // "Nilai Mata Pelajaran", "Minat", "Faktor Eksternal"
            $table->string('code')->unique(); // "nilai", "minat", "eksternal"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criterion_categories');
    }
};