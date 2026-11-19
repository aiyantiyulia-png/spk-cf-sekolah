<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CriterionValue;
use App\Models\CfRule;
use App\Models\Recommendation;
use Illuminate\Http\Request;

class CfRuleController extends Controller
{
    public function index()
    {
        $values = CriterionValue::with(['criterion.stage', 'criterion.cfRules', 'cfRules'])->get();
        return view('admin.cf-rules.index', compact('values'));
    }

    public function edit(CriterionValue $value)
    {
        $value->load('criterion.stage');
        $stage = $value->criterion->stage;

        $recommendations = $stage->recommendations->isNotEmpty()
            ? $stage->recommendations
            : \App\Models\Recommendation::all();

        $existingRules = CfRule::where('criterion_value_id', $value->id)
            ->get()
            ->keyBy('recommendation_id');

        return view('admin.cf-rules.edit', compact('value', 'recommendations', 'existingRules'));
    }

    public function update(Request $request, CriterionValue $value)
    {
        $validated = $request->validate([
            'rules' => 'required|array',
            'rules.*.mb' => 'required|numeric|min:0|max:1',
            'rules.*.md' => 'required|numeric|min:0|max:1',
            'rules.*.reasoning' => 'nullable|string|max:1000',
        ]);

        foreach ($validated['rules'] as $recommendationId => $rule) {
            CfRule::updateOrCreate(
                [
                    'criterion_value_id' => $value->id,
                    'recommendation_id' => $recommendationId,
                ],
                [
                    'mb' => $rule['mb'],
                    'md' => $rule['md'],
                    'reasoning' => $rule['reasoning'] ?? null,
                ]
            );
        }

        return redirect()->route('admin.criteria.edit', $value->criterion_id)
            ->with('success', 'Bobot CF & alasan berhasil disimpan.');
    }
}