@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>{{ $stage->name }}</h4>
            <small class="text-muted">{{ $stage->description }}</small>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('assessments.store', $stage->id) }}">
                @csrf

                @foreach($criteria as $categoryName => $items)
                    <h5 class="mt-4 border-bottom pb-2">{{ $categoryName }}</h5>

                    @foreach($items as $criterion)
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ $criterion->name }}</label>
                            <select name="answers[{{ $criterion->id }}]" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                @foreach($criterion->values as $value)
                                    <option value="{{ $value->id }}">{{ $value->label }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                @endforeach

                <button type="submit" class="btn btn-primary mt-3">Lihat Rekomendasi</button>
            </form>
        </div>
    </div>
</div>
@endsection