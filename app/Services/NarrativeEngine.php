<?php

namespace App\Services;

use App\Models\CfRule;
use App\Models\CriterionCfRule;
use App\Models\Criterion;
use App\Models\NarrativeTemplate;
use App\Models\Recommendation;

class NarrativeEngine
{
    /**
     * Urutan struktur narasi:
     * Opening (per rekomendasi) → Reflection (generik) → Reasoning (dinamis)
     * → Strength (generik) → Challenge (generik) → Future (per rekomendasi)
     * → Motivation (generik) → Closing (generik)
     */
    public function generate(array $answers, int $recommendationId, string $studentName, bool $isPrimary = true): string
    {
        $recommendation = Recommendation::find($recommendationId);
        $criterionIds = array_keys($answers);
        $valueIds = array_values($answers);

        $criteria = Criterion::whereIn('id', $criterionIds)->get()->keyBy('id');

        $categoryReasons = CfRule::whereIn('criterion_value_id', $valueIds)
            ->where('recommendation_id', $recommendationId)
            ->whereNotNull('reasoning')
            ->get()
            ->map(fn($r) => ['reasoning' => $r->reasoning, 'weight' => $r->mb - $r->md]);

        $likertCriterionIds = $criteria->filter(fn($c) => $c->input_type === 'likert')->pluck('id');

        $likertReasons = CriterionCfRule::whereIn('criterion_id', $likertCriterionIds)
            ->where('recommendation_id', $recommendationId)
            ->whereNotNull('reasoning')
            ->get()
            ->map(fn($r) => ['reasoning' => $r->reasoning, 'weight' => $r->mb - $r->md]);

        $reasons = $categoryReasons->concat($likertReasons)
            ->sortByDesc('weight')
            ->take($isPrimary ? 3 : 2)
            ->pluck('reasoning')
            ->values()
            ->all();

        if (empty($reasons)) {
            $reasons = ['Dari semua jawabanmu, arah ini yang paling banyak sejalan dengan dirimu saat ini.'];
        }

        $reasoningBody = implode(' ', $reasons);
        $opening = $this->pickRandomTemplate('opening', $recommendationId, $studentName, $recommendation->name);

        if (!$isPrimary) {
            // Versi ringkas untuk rekomendasi non-utama
            return trim("{$opening}\n\n{$reasoningBody}");
        }

        // Versi lengkap 8-bagian untuk rekomendasi teratas
        $reflection = $this->pickRandomTemplate('reflection', $recommendationId, $studentName, $recommendation->name);
        $strength = $this->pickRandomTemplate('strength', $recommendationId, $studentName, $recommendation->name);
        $challenge = $this->pickRandomTemplate('challenge', $recommendationId, $studentName, $recommendation->name);
        $future = $this->pickRandomTemplate('future', $recommendationId, $studentName, $recommendation->name);
        $motivation = $this->pickRandomTemplate('motivation', $recommendationId, $studentName, $recommendation->name);
        $closing = $this->pickRandomTemplate('closing', $recommendationId, $studentName, $recommendation->name);

        $parts = array_filter([
            $opening, $reflection, $reasoningBody, $strength, $challenge, $future, $motivation, $closing,
        ], fn($part) => trim((string) $part) !== '');

        return implode("\n\n", $parts);
    }

    private function pickRandomTemplate(string $type, int $recommendationId, string $studentName, string $recommendationName): string
    {
        $template = NarrativeTemplate::where('type', $type)
            ->where('is_active', true)
            ->where(function ($q) use ($recommendationId) {
                $q->where('recommendation_id', $recommendationId)
                  ->orWhereNull('recommendation_id');
            })
            ->inRandomOrder()
            ->first();

        return $template ? strtr($template->content, [
            '{siswa}' => $studentName,
            '{rekomendasi}' => $recommendationName,
        ]) : '';
    }
}