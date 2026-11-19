@extends('layouts.admin')

@section('content')
<h3>Edit Template Narasi</h3>

<form method="POST" action="{{ route('admin.narrative-templates.update', $template->id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Jenis</label>
        <select name="type" class="form-control" required>
            <option value="opening" {{ $template->type === 'opening' ? 'selected' : '' }}>Opening (khusus per rekomendasi)</option>
            <option value="reflection" {{ $template->type === 'opening' ? 'selected' : '' }}>Reflection (generik)</option>
            <option value="strength" {{ $template->type === 'opening' ? 'selected' : '' }}>Strength (generik)</option>
            <option value="challenge" {{ $template->type === 'opening' ? 'selected' : '' }}>Challenge (generik)</option>
            <option value="future" {{ $template->type === 'opening' ? 'selected' : '' }}>Future (khusus per rekomendasi)</option>
            <option value="motivation" {{ $template->type === 'opening' ? 'selected' : '' }}>Motivation (generik)</option>
            <option value="closing" {{ $template->type === 'opening' ? 'selected' : '' }}>Closing (generik)</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Khusus untuk Rekomendasi (opsional)</label>
        <select name="recommendation_id" class="form-control">
            <option value="">-- Umum, berlaku untuk semua rekomendasi --</option>
            @foreach($recommendations as $rec)
                <option value="{{ $rec->id }}" {{ $template->recommendation_id == $rec->id ? 'selected' : '' }}>
                    {{ $rec->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Kalimat</label>
        <textarea name="content" class="form-control" rows="3" required>{{ $template->content }}</textarea>
        <small class="text-muted">Gunakan {siswa} untuk nama siswa, {rekomendasi} untuk nama rekomendasi</small>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" class="form-check-input" {{ $template->is_active ? 'checked' : '' }}>
        <label class="form-check-label">Aktifkan template ini</label>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.narrative-templates.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection