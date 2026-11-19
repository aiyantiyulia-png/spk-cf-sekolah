<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stage;
use App\Models\Recommendation;
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function index()
    {
        $stages = Stage::orderBy('order')->withCount('criteria')->get();
        return view('admin.stages.index', compact('stages'));
    }

    public function create()
    {
        $recommendations = Recommendation::all();
        return view('admin.stages.create', compact('recommendations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'phase' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
            'parent_recommendation_id' => 'nullable|exists:recommendations,id',
            'jurusan' => 'nullable|in:rpl,tpm',
            'recommendation_ids' => 'required|array|min:1',
            'recommendation_ids.*' => 'exists:recommendations,id',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $recommendationIds = $validated['recommendation_ids'];
        unset($validated['recommendation_ids']);

        $stage = Stage::create($validated);
        $stage->recommendations()->sync($recommendationIds);

        return redirect()->route('admin.stages.index')->with('success', 'Level baru berhasil dibuat.');
    }

    public function edit(Stage $stage)
    {
        $recommendations = Recommendation::all();
        $selectedRecommendationIds = $stage->recommendations->pluck('id')->toArray();
        return view('admin.stages.edit', compact('stage', 'recommendations', 'selectedRecommendationIds'));
    }

    public function update(Request $request, Stage $stage)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'phase' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
            'parent_recommendation_id' => 'nullable|exists:recommendations,id',
            'jurusan' => 'nullable|in:rpl,tpm',
            'recommendation_ids' => 'required|array|min:1',
            'recommendation_ids.*' => 'exists:recommendations,id',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $recommendationIds = $validated['recommendation_ids'];
        unset($validated['recommendation_ids']);

        $stage->update($validated);
        $stage->recommendations()->sync($recommendationIds);

        return redirect()->route('admin.stages.index')->with('success', 'Level berhasil diperbarui.');
    }

    public function destroy(Stage $stage)
    {
        try {
            $stage->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Level ini masih punya riwayat pengisian siswa, tidak bisa dihapus. Nonaktifkan saja lewat tombol Edit.');
        }

        return redirect()->route('admin.stages.index')->with('success', 'Level berhasil dihapus.');
    }
}