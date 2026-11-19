@extends('layouts.admin')

@section('content')
<h3>Dashboard Admin</h3>
<div class="row mt-4">
    <div class="col-md-4">
        <div class="stat-card">
            <h2>{{ $totalStages }}</h2>
            <p class="text-muted mb-0">Total Level</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h2>{{ $totalAssessments }}</h2>
            <p class="text-muted mb-0">Total Pengisian Siswa</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h2>{{ $totalRecommendations }}</h2>
            <p class="text-muted mb-0">Total Jenis Rekomendasi</p>
        </div>
    </div>
</div>
@endsection