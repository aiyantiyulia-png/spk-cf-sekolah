<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->foreignId('parent_recommendation_id')->nullable()->after('id')
                ->constrained('recommendations')->nullOnDelete();
            $table->string('jurusan')->nullable()->after('parent_recommendation_id'); // 'rpl' / 'tpm' / null = semua
        });
    }

    public function down(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_recommendation_id');
            $table->dropColumn('jurusan');
        });
    }
};