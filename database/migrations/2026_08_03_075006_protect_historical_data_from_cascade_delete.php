<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropForeign(['stage_id']);
            $table->foreign('stage_id')->references('id')->on('stages')->restrictOnDelete();
        });

        Schema::table('assessment_results', function (Blueprint $table) {
            $table->dropForeign(['recommendation_id']);
            $table->foreign('recommendation_id')->references('id')->on('recommendations')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropForeign(['stage_id']);
            $table->foreign('stage_id')->references('id')->on('stages')->cascadeOnDelete();
        });

        Schema::table('assessment_results', function (Blueprint $table) {
            $table->dropForeign(['recommendation_id']);
            $table->foreign('recommendation_id')->references('id')->on('recommendations')->cascadeOnDelete();
        });
    }
};