<?php

namespace Database\Seeders;

use App\Models\CriterionCategory;
use Illuminate\Database\Seeder;

class CriterionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Nilai Mata Pelajaran', 'code' => 'nilai'],
            ['name' => 'Minat', 'code' => 'minat'],
            ['name' => 'Faktor Eksternal', 'code' => 'eksternal'],
        ];

        foreach ($categories as $category) {
            CriterionCategory::updateOrCreate(
                ['code' => $category['code']],
                ['name' => $category['name']]
            );
        }
    }
}