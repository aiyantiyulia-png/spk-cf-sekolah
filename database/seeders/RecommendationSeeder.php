<?php

namespace Database\Seeders;

use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class RecommendationSeeder extends Seeder
{
     public function run(): void
    {
        $recommendations = [
            [
                'name' => 'Bekerja',
                'code' => 'bekerja',
            ],
            [
                'name' => 'Kuliah',
                'code' => 'kuliah',
            ],
            [
                'name' => 'Wirausaha',
                'code' => 'wirausaha',
            ],
        ];

        foreach ($recommendations as $recommendation) {
            Recommendation::updateOrCreate(
                ['code' => $recommendation['code']],
                ['name' => $recommendation['name']]
            );
        }
    }
}