<?php

namespace App\Services;

use App\Models\Recommendation;
use App\Models\CfRule;
use App\Models\CriterionCfRule;
use App\Models\Criterion;
use App\Models\CriterionValue;
use Illuminate\Support\Collection;

class CfEngine
{
    /**
     * @param array $answers  Format: [criterion_id => criterion_value_id, ...]
     */
    public function calculate(array $answers, int $stageId): Collection
    {
        $stage = \App\Models\Stage::with('recommendations')->find($stageId);
        $recommendations = $stage && $stage->recommendations->isNotEmpty()
            ? $stage->recommendations
            : Recommendation::all();

        $criterionIds = array_keys($answers);
        $valueIds = array_values($answers);

        $criteria = Criterion::whereIn('id', $criterionIds)->get()->keyBy('id');
        $values = CriterionValue::whereIn('id', $valueIds)->get()->keyBy('id');

        // Preload semua rule yang relevan sekali saja (efisien)
        $categoryRules = CfRule::whereIn('criterion_value_id', $valueIds)->get();
        $likertRules = CriterionCfRule::whereIn('criterion_id', $criterionIds)->get();

        $results = collect();

        foreach ($recommendations as $recommendation) {
            $finalCf = null;

            foreach ($answers as $criterionId => $criterionValueId) {
                $criterion = $criteria->get($criterionId);
                $value = $values->get($criterionValueId);

                if (!$criterion || !$value) {
                    continue;
                }

                $cf = null;

                if ($criterion->input_type === 'likert') {
                    // Pendekatan CF klasik: CF(Rule) x CF(User)
                    $rule = $likertRules->first(fn($r) =>
                        $r->criterion_id === $criterion->id &&
                        $r->recommendation_id === $recommendation->id
                    );

                    if ($rule) {
                        $baseCf = (float) $rule->mb - (float) $rule->md;
                        $userCf = (float) ($value->user_cf_value ?? 0);
                        $cf = $baseCf * $userCf;
                    }
                } else {
                    // Pendekatan kategori/fakta: bobot langsung per pilihan jawaban
                    $rule = $categoryRules->first(fn($r) =>
                        $r->criterion_value_id === $value->id &&
                        $r->recommendation_id === $recommendation->id
                    );

                    if ($rule) {
                        $cf = (float) $rule->mb - (float) $rule->md;
                    }
                }

                if ($cf !== null) {
                    $finalCf = $this->combineCf($finalCf, $cf);
                }
            }

            $results->push([
                'recommendation' => $recommendation,
                'cf_value' => round($finalCf ?? 0, 4),
                'percentage' => round(($finalCf ?? 0) * 100, 2),
            ]);
        }

        return $results->sortByDesc('cf_value')->values();
    }

    private function combineCf(?float $cfOld, float $cfNew): float
    {
        if ($cfOld === null) {
            return $cfNew;
        }

        if ($cfOld >= 0 && $cfNew >= 0) {
            return $cfOld + $cfNew * (1 - $cfOld);
        }

        if ($cfOld < 0 && $cfNew < 0) {
            return $cfOld + $cfNew * (1 + $cfOld);
        }

        return ($cfOld + $cfNew) / (1 - min(abs($cfOld), abs($cfNew)));
    }
}