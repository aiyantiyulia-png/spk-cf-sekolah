<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use App\Models\CriterionCfRule;
use App\Models\Recommendation;
use Illuminate\Http\Request;

class CriterionCfRuleController extends Controller
{
    public function edit(Criterion $criterion)
    {
        $criterion->load('stage');
        $stage = $criterion->stage;

        $recommendations = $stage->recommendations->isNotEmpty()
            ? $stage->recommendations
            : \App\Models\Recommendation::all();

        $existingRules = CriterionCfRule::where('criterion_id', $criterion->id)
            ->get()
            ->keyBy('recommendation_id');

        return view('admin.criteria.cf-edit', compact('criterion', 'recommendations', 'existingRules'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'rules' => 'required|array',
            'rules.*.mb' => 'required|numeric|min:0|max:1',
            'rules.*.md' => 'required|numeric|min:0|max:1',
            'rules.*.reasoning' => 'nullable|string|max:1000',
        ]);

        foreach ($validated['rules'] as $recommendationId => $rule) {
            CriterionCfRule::updateOrCreate(
                ['criterion_id' => $criterion->id, 'recommendation_id' => $recommendationId],
                ['mb' => $rule['mb'], 'md' => $rule['md'], 'reasoning' => $rule['reasoning'] ?? null]
            );
        }

        return redirect()->route('admin.criteria.edit', $criterion->id)
            ->with('success', 'Bobot CF pertanyaan berhasil disimpan.');
    }
}