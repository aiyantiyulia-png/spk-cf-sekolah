@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Hasil Rekomendasi</h4>
        </div>
        <div class="card-body">
            @foreach($results as $index => $result)
                <div class="mb-4 p-3 border rounded {{ $index === 0 ? 'border-success bg-light' : '' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            {{ $result->recommendation->name }}
                            @if($index === 0)
                                <span class="badge bg-success">Paling Direkomendasikan</span>
                            @endif
                        </h5>
                        <h5 class="mb-0">{{ number_format($result->cf_value * 100, 2) }}%</h5>
                    </div>
                    <div class="progress mt-2" style="height: 8px;">
                        <div class="progress-bar {{ $index === 0 ? 'bg-success' : 'bg-secondary' }}"
                             style="width: {{ max($result->cf_value * 100, 0) }}%"></div>
                    </div>

                    @if($result->narrative)
                        <div class="narrative-box">{{ $result->narrative }}</div>
                    @endif
                </div>
            @endforeach

            <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection