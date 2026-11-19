@extends('layouts.admin')

@section('content')
<h3>Atur Bobot CF & Alasan</h3>
<p class="text-muted">
    Pertanyaan: <strong>{{ $value->criterion->name }}</strong><br>
    Pilihan Jawaban: <strong>{{ $value->label }}</strong>
</p>

<form method="POST" action="{{ route('admin.cf-rules.update', $value->id) }}">
    @csrf @method('PUT')

    @foreach($recommendations as $rec)
        @php $existing = $existingRules[$rec->id] ?? null; @endphp
        <div class="card mb-3">
            <div class="card-header bg-light">
                <strong>{{ $rec->name }}</strong>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label class="form-label">MB (Mendukung)</label>
                        <input type="number" step="0.01" min="0" max="1"
                               name="rules[{{ $rec->id }}][mb]"
                               class="form-control"
                               value="{{ $existing->mb ?? 0 }}" required>
                        <small class="text-muted">0 - 1, makin tinggi makin mendukung</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">MD (Menolak)</label>
                        <input type="number" step="0.01" min="0" max="1"
                               name="rules[{{ $rec->id }}][md]"
                               class="form-control"
                               value="{{ $existing->md ?? 0 }}" required>
                        <small class="text-muted">0 - 1, makin tinggi makin menolak</small>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Alasan (kalimat ala guru BK, dipakai kalau rekomendasi ini muncul di hasil)</label>
                    <textarea name="rules[{{ $rec->id }}][reasoning]" class="form-control" rows="2"
                        placeholder="Contoh: Dari jawabanmu di pertanyaan ini, terlihat kamu memang lebih nyaman belajar sambil praktik langsung...">{{ $existing->reasoning ?? '' }}</textarea>
                </div>
            </div>
        </div>
    @endforeach

    <button class="btn btn-primary">Simpan Semua Bobot</button>
    <a href="{{ route('admin.criteria.edit', $value->criterion_id) }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection