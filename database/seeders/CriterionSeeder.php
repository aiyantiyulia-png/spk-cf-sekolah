<?php

namespace Database\Seeders;

use App\Models\Stage;
use App\Models\CriterionCategory;
use App\Models\Criterion;
use App\Models\CriterionValue;
use App\Models\CfRule;
use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    public function run(): void
    {
        $stage = Stage::where('order', 1)->first();

        $catNilai = CriterionCategory::where('code', 'nilai')->first();
        $catMinat = CriterionCategory::where('code', 'minat')->first();
        $catEksternal = CriterionCategory::where('code', 'eksternal')->first();

        $bekerja = Recommendation::where('code', 'bekerja')->first();
        $kuliah = Recommendation::where('code', 'kuliah')->first();
        $wirausaha = Recommendation::where('code', 'wirausaha')->first();

        // ============================
        // 1. KRITERIA: Nilai Rata-rata
        // ============================
        $nilaiRataRata = Criterion::create([
            'stage_id' => $stage->id,
            'criterion_category_id' => $catNilai->id,
            'name' => 'Nilai Rata-rata Rapor',
            'input_type' => 'select',
            'order' => 1,
        ]);

        $vTinggi = CriterionValue::create([
            'criterion_id' => $nilaiRataRata->id,
            'label' => '85 - 100 (Sangat Baik)',
            'min_value' => 85, 'max_value' => 100, 'order' => 1,
        ]);
        $vSedang = CriterionValue::create([
            'criterion_id' => $nilaiRataRata->id,
            'label' => '70 - 84 (Baik)',
            'min_value' => 70, 'max_value' => 84, 'order' => 2,
        ]);
        $vRendah = CriterionValue::create([
            'criterion_id' => $nilaiRataRata->id,
            'label' => '< 70 (Cukup)',
            'min_value' => 0, 'max_value' => 69, 'order' => 3,
        ]);

        // Bobot CF: nilai tinggi -> kuat mendukung Kuliah
        CfRule::create(['criterion_value_id' => $vTinggi->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.8, 'md' => 0.1]);
        CfRule::create(['criterion_value_id' => $vTinggi->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.3, 'md' => 0.2]);
        CfRule::create(['criterion_value_id' => $vTinggi->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.3, 'md' => 0.2]);

        CfRule::create(['criterion_value_id' => $vSedang->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.5, 'md' => 0.3]);
        CfRule::create(['criterion_value_id' => $vSedang->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.5, 'md' => 0.2]);
        CfRule::create(['criterion_value_id' => $vSedang->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.5, 'md' => 0.2]);

        CfRule::create(['criterion_value_id' => $vRendah->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.2, 'md' => 0.5]);
        CfRule::create(['criterion_value_id' => $vRendah->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.6, 'md' => 0.1]);
        CfRule::create(['criterion_value_id' => $vRendah->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.6, 'md' => 0.1]);

        // ============================
        // 2. KRITERIA: Minat
        // ============================
        $minat = Criterion::create([
            'stage_id' => $stage->id,
            'criterion_category_id' => $catMinat->id,
            'name' => 'Minat Utama Siswa',
            'input_type' => 'select',
            'order' => 2,
        ]);

        $mAkademik = CriterionValue::create(['criterion_id' => $minat->id, 'label' => 'Akademik / Ilmu Pengetahuan', 'order' => 1]);
        $mKerja = CriterionValue::create(['criterion_id' => $minat->id, 'label' => 'Langsung Bekerja', 'order' => 2]);
        $mBisnis = CriterionValue::create(['criterion_id' => $minat->id, 'label' => 'Bisnis / Usaha Sendiri', 'order' => 3]);

        CfRule::create(['criterion_value_id' => $mAkademik->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.9, 'md' => 0.05]);
        CfRule::create(['criterion_value_id' => $mAkademik->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.2, 'md' => 0.4]);
        CfRule::create(['criterion_value_id' => $mAkademik->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.2, 'md' => 0.4]);

        CfRule::create(['criterion_value_id' => $mKerja->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.9, 'md' => 0.05]);
        CfRule::create(['criterion_value_id' => $mKerja->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.2, 'md' => 0.5]);
        CfRule::create(['criterion_value_id' => $mKerja->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.3, 'md' => 0.3]);

        CfRule::create(['criterion_value_id' => $mBisnis->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.9, 'md' => 0.05]);
        CfRule::create(['criterion_value_id' => $mBisnis->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.3, 'md' => 0.3]);
        CfRule::create(['criterion_value_id' => $mBisnis->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.2, 'md' => 0.5]);

        // ============================
        // 3. KRITERIA: Kondisi Ekonomi Keluarga
        // ============================
        $ekonomi = Criterion::create([
            'stage_id' => $stage->id,
            'criterion_category_id' => $catEksternal->id,
            'name' => 'Kondisi Ekonomi Keluarga',
            'input_type' => 'select',
            'order' => 3,
        ]);

        $eMampu = CriterionValue::create(['criterion_id' => $ekonomi->id, 'label' => 'Mampu', 'order' => 1]);
        $eCukup = CriterionValue::create(['criterion_id' => $ekonomi->id, 'label' => 'Cukup', 'order' => 2]);
        $eKurang = CriterionValue::create(['criterion_id' => $ekonomi->id, 'label' => 'Kurang Mampu', 'order' => 3]);

        CfRule::create(['criterion_value_id' => $eMampu->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.8, 'md' => 0.1]);
        CfRule::create(['criterion_value_id' => $eMampu->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.3, 'md' => 0.3]);
        CfRule::create(['criterion_value_id' => $eMampu->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.5, 'md' => 0.2]);

        CfRule::create(['criterion_value_id' => $eCukup->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.5, 'md' => 0.3]);
        CfRule::create(['criterion_value_id' => $eCukup->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.5, 'md' => 0.2]);
        CfRule::create(['criterion_value_id' => $eCukup->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.5, 'md' => 0.2]);

        CfRule::create(['criterion_value_id' => $eKurang->id, 'recommendation_id' => $bekerja->id, 'mb' => 0.8, 'md' => 0.1]);
        CfRule::create(['criterion_value_id' => $eKurang->id, 'recommendation_id' => $wirausaha->id, 'mb' => 0.6, 'md' => 0.2]);
        CfRule::create(['criterion_value_id' => $eKurang->id, 'recommendation_id' => $kuliah->id, 'mb' => 0.2, 'md' => 0.6]);
    }
}