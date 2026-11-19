<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cf_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criterion_value_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();
            $table->decimal('mb', 3, 2)->default(0); // Measure of Belief (0 - 1)
            $table->decimal('md', 3, 2)->default(0); // Measure of Disbelief (0 - 1)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cf_rules');
    }
};