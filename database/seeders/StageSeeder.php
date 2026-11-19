<?php

namespace Database\Seeders;

use App\Models\Stage;
use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        $stage = Stage::updateOrCreate(
            ['phase' => 1, 'order' => 1],
            [
                'name' => 'Level 1',
                'description' => 'Penjurusan tahap awal (Bekerja / Kuliah / Wirausaha)',
                'is_active' => true,
                'parent_recommendation_id' => null,
                'jurusan' => null,
            ]
        );

        $recommendations = Recommendation::whereIn('code', [
            'bekerja',
            'kuliah',
            'wirausaha',
        ])->get();

        $stage->recommendations()->sync(
            $recommendations->pluck('id')
        );
    }
}