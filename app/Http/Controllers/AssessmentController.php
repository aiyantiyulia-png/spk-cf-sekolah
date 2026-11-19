<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentResult;
use App\Services\CfEngine;
use App\Services\NarrativeEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    public function create(Stage $stage)
    {
        $this->authorizeStageAccess($stage);

        $criteria = $stage->criteria()
            ->where('is_active', true)
            ->with(['category', 'values' => function ($q) {
                $q->orderBy('order');
            }])
            ->orderBy('order')
            ->get()
            ->groupBy(fn($criterion) => $criterion->category->name);

        return view('assessments.create', compact('stage', 'criteria'));
    }

    public function store(Request $request, Stage $stage, CfEngine $cfEngine, NarrativeEngine $narrativeEngine)
    {
        $this->authorizeStageAccess($stage);

        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|exists:criterion_values,id',
        ]);

        $activeCriterionIds = $stage->criteria()->where('is_active', true)->pluck('id')->toArray();
        $answeredCriterionIds = array_map('intval', array_keys($validated['answers']));

        $missing = array_diff($activeCriterionIds, $answeredCriterionIds);

        if (!empty($missing)) {
            return back()->withErrors(['answers' => 'Masih ada pertanyaan yang belum kamu jawab. Mohon lengkapi semua pertanyaan sebelum mengirim.'])->withInput();
        }

        foreach ($validated['answers'] as $criterionId => $criterionValueId) {
            if (!in_array((int) $criterionId, $activeCriterionIds, true)) {
                abort(422, 'Data jawaban tidak valid untuk kuisioner ini.');
            }

            $belongsToCriterion = \App\Models\CriterionValue::where('id', $criterionValueId)
                ->where('criterion_id', $criterionId)
                ->exists();

            if (!$belongsToCriterion) {
                abort(422, 'Pilihan jawaban tidak sesuai dengan pertanyaannya.');
            }
        }

        $assessment = Assessment::create([
            'user_id' => Auth::id(),
            'stage_id' => $stage->id,
            'submitted_at' => now(),
        ]);

        foreach ($validated['answers'] as $criterionId => $criterionValueId) {
            AssessmentAnswer::create([
                'assessment_id' => $assessment->id,
                'criterion_id' => $criterionId,
                'criterion_value_id' => $criterionValueId,
            ]);
        }

        $results = $cfEngine->calculate($validated['answers'], $stage->id);
        $studentName = Auth::user()->name;

        foreach ($results as $index => $result) {
            $narrative = $narrativeEngine->generate(
                $validated['answers'],
                $result['recommendation']->id,
                $studentName,
                $index === 0
            );

            AssessmentResult::create([
                'assessment_id' => $assessment->id,
                'recommendation_id' => $result['recommendation']->id,
                'cf_value' => $result['cf_value'],
                'narrative' => $narrative,
            ]);
        }

        return redirect()->route('assessments.result', $assessment->id);
    }

    public function result(Assessment $assessment)
    {
        if ($assessment->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $results = $assessment->results()
            ->with('recommendation')
            ->orderByDesc('cf_value')
            ->get();

        return view('assessments.result', compact('assessment', 'results'));
    }

    private function authorizeStageAccess(Stage $stage): void
    {
        if (!$stage->is_active) {
            abort(404);
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        if ($stage->isBaseLevel()) {
            return;
        }

        if ($stage->jurusan && $stage->jurusan !== $user->jurusan) {
            abort(403, 'Level ini bukan untuk jurusanmu.');
        }

        $latestAssessment = Assessment::where('user_id', $user->id)
            ->latest('submitted_at')
            ->with('results')
            ->first();

        $topRecommendationId = $latestAssessment
            ? optional($latestAssessment->results->sortByDesc('cf_value')->first())->recommendation_id
            : null;

        if ($topRecommendationId !== $stage->parent_recommendation_id) {
            abort(403, 'Level ini hanya bisa diakses kalau hasil pengisian TERBARU-mu mengarah ke rekomendasi yang sesuai.');
        }
    }
}