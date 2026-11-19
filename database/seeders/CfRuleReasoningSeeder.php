<?php

namespace Database\Seeders;

use App\Models\CriterionValue;
use App\Models\CfRule;
use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class CfRuleReasoningSeeder extends Seeder
{
    public function run(): void
    {
        $kuliah = Recommendation::where('code', 'kuliah')->first();
        $bekerja = Recommendation::where('code', 'bekerja')->first();
        $wirausaha = Recommendation::where('code', 'wirausaha')->first();

        $nilaiTinggi = CriterionValue::where('label', 'like', '85 - 100%')->first();
        $minatAkademik = CriterionValue::where('label', 'Akademik / Ilmu Pengetahuan')->first();
        $ekonomiMampu = CriterionValue::where('label', 'Mampu')->first();
        $minatBisnis = CriterionValue::where('label', 'Bisnis / Usaha Sendiri')->first();
        $ekonomiKurang = CriterionValue::where('label', 'Kurang Mampu')->first();

        CfRule::where('criterion_value_id', $nilaiTinggi->id)->where('recommendation_id', $kuliah->id)
            ->update(['reasoning' => 'Nilai akademikmu selama ini konsisten bagus, itu bukan kebetulan — itu tanda kamu punya kebiasaan belajar yang akan sangat membantu kalau melanjutkan ke jenjang kuliah.']);

        CfRule::where('criterion_value_id', $minatAkademik->id)->where('recommendation_id', $kuliah->id)
            ->update(['reasoning' => 'Kamu juga menunjukkan ketertarikan besar ke hal-hal akademik, artinya secara minat pun kamu memang condong ke arah menuntut ilmu lebih dalam lagi.']);

        CfRule::where('criterion_value_id', $ekonomiMampu->id)->where('recommendation_id', $kuliah->id)
            ->update(['reasoning' => 'Dan dari sisi keluarga, kondisinya juga cukup mendukung kalau kamu ingin fokus kuliah tanpa harus terlalu memikirkan beban lain.']);

        CfRule::where('criterion_value_id', $minatBisnis->id)->where('recommendation_id', $wirausaha->id)
            ->update(['reasoning' => 'Kamu punya ketertarikan yang kuat ke dunia usaha, itu modal penting yang tidak semua orang punya di usia segini.']);

        CfRule::where('criterion_value_id', $ekonomiKurang->id)->where('recommendation_id', $bekerja->id)
            ->update(['reasoning' => 'Bapak/Ibu juga lihat kondisi di rumah saat ini mungkin butuh kamu untuk segera bisa membantu, dan bekerja adalah jalan yang realistis untuk itu.']);
    }
}