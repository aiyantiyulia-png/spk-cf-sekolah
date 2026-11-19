@extends('layouts.admin')

@section('content')
<h3>Atur Bobot CF - Pertanyaan (Skala Likert)</h3>
<p class="text-muted">Pertanyaan: <strong>{{ $criterion->name }}</strong></p>
<p class="text-muted small">Bobot ini berlaku untuk SEMUA pilihan jawaban. Nilai akhir akan dikalikan dengan Nilai CF User dari pilihan yang dipilih siswa.</p>

<form method="POST" action="{{ route('admin.criteria.cf.update', $criterion->id) }}">
    @csrf @method('PUT')

    @foreach($recommendations as $rec)
        @php $existing = $existingRules[$rec->id] ?? null; @endphp
        <div class="card mb-3">
            <div class="card-header bg-light"><strong>{{ $rec->name }}</strong></div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label class="form-label">MB (Mendukung)</label>
                        <input type="number" step="0.01" min="0" max="1" name="rules[{{ $rec->id }}][mb]"
                               class="form-control" value="{{ $existing->mb ?? 0 }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">MD (Menolak)</label>
                        <input type="number" step="0.01" min="0" max="1" name="rules[{{ $rec->id }}][md]"
                               class="form-control" value="{{ $existing->md ?? 0 }}" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Alasan (ala guru BK)</label>
                    <textarea name="rules[{{ $rec->id }}][reasoning]" class="form-control" rows="2">{{ $existing->reasoning ?? '' }}</textarea>
                </div>
            </div>
        </div>
    @endforeach

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.criteria.edit', $criterion->id) }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection