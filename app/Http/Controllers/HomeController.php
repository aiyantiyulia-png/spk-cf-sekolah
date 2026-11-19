<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $activeStages = Stage::where('phase', 1)
            ->where('is_active', true)->orderBy('order')->get();

        $history = Assessment::where('user_id', Auth::id())
            ->with(['stage', 'results' => function ($q) {
                $q->orderByDesc('cf_value')->with('recommendation');
            }])
            ->latest('submitted_at')
            ->get();

        // Cek apakah ada Level lanjutan (Level 2) yang tersedia berdasarkan hasil & jurusan siswa
        $nextStages = collect();
        $jurusan = Auth::user()->jurusan;

        $latestAssessment = $history->first();

        if ($latestAssessment) {
            $topRecommendationId = optional($latestAssessment->results->sortByDesc('cf_value')->first())->recommendation_id;

            if ($topRecommendationId) {
                $nextStages = Stage::where('parent_recommendation_id', $topRecommendationId)
                    ->where('is_active', true)
                    ->where(function ($q) use ($jurusan) {
                        $q->whereNull('jurusan')->orWhere('jurusan', $jurusan);
                    })
                    ->get();
            }
        }

        return view('home', compact('activeStages', 'history', 'nextStages'));
    }
}