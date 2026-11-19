<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use App\Models\CriterionValue;
use Illuminate\Http\Request;

class CriterionValueController extends Controller
{
    public function updateCf(Request $request, CriterionValue $value)
    {
        $validated = $request->validate([
            'user_cf_value' => 'required|numeric|min:0|max:1',
        ]);

        $value->update($validated);

        return back()->with('success', 'Nilai CF User berhasil disimpan.');
    }

    public function store(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'order' => 'required|integer|min:1',
        ]);

        $validated['criterion_id'] = $criterion->id;

        CriterionValue::create($validated);

        return redirect()->route('admin.criteria.edit', $criterion->id)
            ->with('success', 'Pilihan jawaban berhasil ditambahkan.');
    }

    public function destroy(CriterionValue $value)
    {
        $criterionId = $value->criterion_id;
        $value->delete();

        return redirect()->route('admin.criteria.edit', $criterionId)
            ->with('success', 'Pilihan jawaban berhasil dihapus.');
    }
}