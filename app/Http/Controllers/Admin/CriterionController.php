<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stage;
use App\Models\Criterion;
use App\Models\CriterionCategory;
use Illuminate\Http\Request;

class CriterionController extends Controller
{
    // Menampilkan semua pertanyaan milik 1 Level tertentu
    public function index(Stage $stage)
    {
        $criteria = $stage->criteria()
            ->with('category', 'values')
            ->orderBy('order')
            ->get();

        return view('admin.criteria.index', compact('stage', 'criteria'));
    }

    public function create(Stage $stage)
    {
        $categories = CriterionCategory::all();
        $nextOrder = $stage->criteria()->count() + 1;

        return view('admin.criteria.create', compact('stage', 'categories', 'nextOrder'));
    }

    public function store(Request $request, Stage $stage)
    {
        $validated = $request->validate([
            'criterion_category_id' => 'required|exists:criterion_categories,id',
            'name' => 'required|string|max:500',
            'input_type' => 'required|in:likert,category',
            'order' => 'required|integer|min:1',
        ]);

        $validated['stage_id'] = $stage->id;
        $validated['is_active'] = $request->has('is_active');

        $criterion = Criterion::create($validated);

        return redirect()->route('admin.criteria.edit', $criterion->id)
            ->with('success', 'Pertanyaan berhasil dibuat. Sekarang tambahkan pilihan jawabannya di bawah.');
    }

    // Karena pakai ->shallow(), route ini tidak butuh $stage lagi, cukup $criterion
    public function edit(Criterion $criterion)
    {
        $categories = CriterionCategory::all();
        $criterion->load('values');
        return view('admin.criteria.edit', compact('criterion', 'categories'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'criterion_category_id' => 'required|exists:criterion_categories,id',
            'name' => 'required|string|max:500',
        //    'input_type' => 'required|in:likert,category',
            'order' => 'required|integer|min:1',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $criterion->update($validated);

        return redirect()->route('admin.criteria.edit', $criterion->id)
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(Criterion $criterion)
    {
        if ($criterion->assessmentAnswers()->exists()) {
            return back()->with('error', 'Pertanyaan ini sudah pernah dijawab siswa. Nonaktifkan saja (uncheck "Aktifkan pertanyaan ini"), jangan dihapus, supaya riwayat jawaban tetap utuh.');
        }

        $stageId = $criterion->stage_id;
        $criterion->delete();

        return redirect()->route('admin.stages.criteria.index', $stageId)->with('success', 'Pertanyaan berhasil dihapus.');
    }
}