@extends('layouts.admin')

@section('content')
<h3>Tambah Template Narasi</h3>

<form method="POST" action="{{ route('admin.narrative-templates.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Jenis</label>
        <select name="type" class="form-control" required>
            <option value="opening">Opening (khusus per rekomendasi)</option>
            <option value="reflection">Reflection (generik)</option>
            <option value="strength">Strength (generik)</option>
            <option value="challenge">Challenge (generik)</option>
            <option value="future">Future (khusus per rekomendasi)</option>
            <option value="motivation">Motivation (generik)</option>
            <option value="closing">Closing (generik)</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Khusus untuk Rekomendasi (opsional)</label>
        <select name="recommendation_id" class="form-control">
            <option value="">-- Umum, berlaku untuk semua rekomendasi --</option>
            @foreach($recommendations as $rec)
                <option value="{{ $rec->id }}">{{ $rec->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Kalimat</label>
        <textarea name="content" class="form-control" rows="3" placeholder="Gunakan {siswa} untuk nama siswa, {rekomendasi} untuk nama rekomendasi" required></textarea>
        <small class="text-muted">Contoh: "{siswa}, dari jawabanmu tadi arah {rekomendasi} sepertinya paling cocok."</small>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" class="form-check-input" checked>
        <label class="form-check-label">Aktifkan template ini</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.narrative-templates.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection