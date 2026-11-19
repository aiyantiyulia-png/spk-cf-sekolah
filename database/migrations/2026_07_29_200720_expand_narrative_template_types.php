<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE narrative_templates MODIFY COLUMN type VARCHAR(30) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE narrative_templates MODIFY COLUMN type ENUM('opening','closing') NOT NULL");
    }
};