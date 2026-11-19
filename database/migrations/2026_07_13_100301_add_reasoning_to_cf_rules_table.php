<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cf_rules', function (Blueprint $table) {
            $table->text('reasoning')->nullable()->after('md');
        });
    }

    public function down(): void
    {
        Schema::table('cf_rules', function (Blueprint $table) {
            $table->dropColumn('reasoning');
        });
    }
};