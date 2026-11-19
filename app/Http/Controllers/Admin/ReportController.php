<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Stage;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $stages = Stage::orderBy('order')->get();

        $query = Assessment::with(['user', 'stage', 'results' => function ($q) {
            $q->orderByDesc('cf_value')->with('recommendation');
        }])->latest('submitted_at');

        // Filter opsional: per Level
        if ($request->filled('stage_id')) {
            $query->where('stage_id', $request->stage_id);
        }

        // Filter opsional: cari nama siswa
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $assessments = $query->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('assessments', 'stages'));
    }

    public function show(Assessment $assessment)
    {
        $assessment->load(['user', 'stage', 'results.recommendation']);

        $answers = \App\Models\AssessmentAnswer::where('assessment_id', $assessment->id)
            ->with(['criterion.category', 'criterionValue'])
            ->get()
            ->sortBy(fn($a) => $a->criterion->order ?? 0);

        $breakdown = $answers->map(function ($answer) {
            $criterion = $answer->criterion;
            $value = $answer->criterionValue;

            if ($criterion->input_type === 'likert') {
                $rules = \App\Models\CriterionCfRule::where('criterion_id', $criterion->id)
                    ->with('recommendation')->get();
            } else {
                $rules = \App\Models\CfRule::where('criterion_value_id', $value->id)
                    ->with('recommendation')->get();
            }

            return [
                'criterion' => $criterion,
                'value' => $value,
                'rules' => $rules,
            ];
        });

        return view('admin.reports.show', compact('assessment', 'answers', 'breakdown'));
    }

    public function destroy(Assessment $assessment)
    {
        $assessment->delete(); // cascade otomatis hapus assessment_answers & assessment_results terkait

        return back()->with('success', 'Riwayat pengisian berhasil dihapus.');
    }

    public function destroyEmpty()
    {
        $emptyIds = Assessment::whereDoesntHave('results')->pluck('id');
        Assessment::whereIn('id', $emptyIds)->delete();

        return back()->with('success', "{$emptyIds->count()} riwayat kosong berhasil dibersihkan.");
    }
}