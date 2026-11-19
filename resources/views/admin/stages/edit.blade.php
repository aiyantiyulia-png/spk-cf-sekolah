@extends('layouts.admin')

@section('content')
<h3>Edit Level</h3>
<form method="POST" action="{{ route('admin.stages.update', $stage->id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Level</label>
        <input type="text" name="name" class="form-control" value="{{ $stage->name }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control">{{ $stage->description }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Fase/Tingkat Level</label>
        <input type="number" name="phase" class="form-control" value="{{ $stage->phase ?? 1 }}" min="1" required>
        <small class="text-muted">Isi 1 untuk Level 1 (dasar), 2 untuk semua varian Level 2, dst. Beberapa Stage boleh punya angka fase yang sama (misal 6 varian Level 2).</small>
    </div>
    <div class="mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ $stage->order }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Level Ini Lanjutan dari Rekomendasi Apa? (Opsional)</label>
        <select name="parent_recommendation_id" class="form-control">
            <option value="">-- Level Dasar (seperti Level 1) --</option>
            @foreach($recommendations as $rec)
                <option value="{{ $rec->id }}" {{ $stage->parent_recommendation_id == $rec->id ? 'selected' : '' }}>{{ $rec->name }}</option>
            @endforeach
        </select>
        <small class="text-muted">Kosongkan kalau ini Level dasar/general seperti Level 1.</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Khusus Jurusan (Opsional)</label>
        <select name="jurusan" class="form-control">
            <option value="">-- Berlaku Semua Jurusan --</option>
            <option value="rpl">RPL</option>
            <option value="tpm">TPM</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Rekomendasi yang Berlaku di Level Ini</label>
        <div class="border rounded p-3">
            @foreach($recommendations as $rec)
                <div class="form-check">
                    <input type="checkbox" name="recommendation_ids[]" value="{{ $rec->id }}" class="form-check-input" id="rec-{{ $rec->id }}" {{ in_array($rec->id, $selectedRecommendationIds) ? 'checked' : '' }}>
                    <label class="form-check-label" for="rec-{{ $rec->id }}">{{ $rec->name }}</label>
                </div>
            @endforeach
        </div>
        <small class="text-muted">Untuk Level 1, centang Bekerja/Kuliah/Wirausaha. Untuk Level 2, centang daftar profesi/jurusan yang relevan.</small>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" class="form-check-input" {{ $stage->is_active ? 'checked' : '' }}>
        <label class="form-check-label">Aktifkan Level ini</label>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.stages.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection