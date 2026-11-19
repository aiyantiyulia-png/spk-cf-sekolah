<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('narrative_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recommendation_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['opening', 'closing']); // pembuka atau penutup
            $table->text('content'); // boleh pakai {siswa} dan {rekomendasi}
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('narrative_templates');
    }
};