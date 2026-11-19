<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criterion_cf_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criterion_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();
            $table->decimal('mb', 3, 2)->default(0);
            $table->decimal('md', 3, 2)->default(0);
            $table->text('reasoning')->nullable();
            $table->timestamps();

            $table->unique(['criterion_id', 'recommendation_id']); // 1 pasang MB/MD per kombinasi
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criterion_cf_rules');
    }
};