<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stage;
use App\Models\Assessment;
use App\Models\Recommendation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStages = Stage::count();
        $totalAssessments = Assessment::count();
        $totalRecommendations = Recommendation::count();

        return view('admin.dashboard', compact('totalStages', 'totalAssessments', 'totalRecommendations'));
    }
}