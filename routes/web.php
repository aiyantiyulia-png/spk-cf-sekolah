<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\Admin\StageController;
use App\Http\Controllers\Admin\CriterionController;
use App\Http\Controllers\Admin\CfRuleController;
use App\Http\Controllers\Admin\NarrativeTemplateController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RecommendationController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/assessment/{stage}', [AssessmentController::class, 'create'])->name('assessments.create');
    Route::post('/assessment/{stage}', [AssessmentController::class, 'store'])->name('assessments.store');
    Route::get('/assessment/result/{assessment}', [AssessmentController::class, 'result'])->name('assessments.result');
});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('stages', StageController::class);
    Route::resource('stages.criteria', CriterionController::class)->shallow();
    Route::post('criteria/{criterion}/values', [\App\Http\Controllers\Admin\CriterionValueController::class, 'store'])
        ->name('criteria.values.store');
    Route::delete('values/{value}', [\App\Http\Controllers\Admin\CriterionValueController::class, 'destroy'])
        ->name('criteria.values.destroy');
    Route::get('criteria/{criterion}/cf', [\App\Http\Controllers\Admin\CriterionCfRuleController::class, 'edit'])
        ->name('criteria.cf.edit');
    Route::put('criteria/{criterion}/cf', [\App\Http\Controllers\Admin\CriterionCfRuleController::class, 'update'])
        ->name('criteria.cf.update');
    Route::put('values/{value}/cf', [\App\Http\Controllers\Admin\CriterionValueController::class, 'updateCf'])
        ->name('criteria.values.update-cf');
    Route::get('cf-rules', [CfRuleController::class, 'index'])->name('cf-rules.index');
    Route::get('cf-rules/{value}/edit', [CfRuleController::class, 'edit'])->name('cf-rules.edit');
    Route::put('cf-rules/{value}', [CfRuleController::class, 'update'])->name('cf-rules.update');
    Route::resource('narrative-templates', NarrativeTemplateController::class);
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::delete('reports/{assessment}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::delete('reports/cleanup-empty', [ReportController::class, 'destroyEmpty'])->name('reports.cleanup-empty');
    Route::get('reports/{assessment}/detail', [ReportController::class, 'show'])->name('reports.show');
    Route::resource('recommendations', RecommendationController::class);
    Route::resource('users', UserController::class)->except(['show']);
    Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
});
