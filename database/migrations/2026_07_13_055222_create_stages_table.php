<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // "Level 1", "Level 2"
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true); // aktif/nonaktif tanpa hapus data
            $table->integer('order')->default(1);        // urutan tampil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};