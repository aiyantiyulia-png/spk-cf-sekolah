@extends('layouts.admin')

@section('content')
<h3>Tambah Pertanyaan Baru - {{ $stage->name }}</h3>

<form method="POST" action="{{ route('admin.stages.criteria.store', $stage->id) }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="criterion_category_id" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Pertanyaan</label>
        <textarea name="name" class="form-control" rows="2" placeholder="Contoh: Saya senang belajar bersama teman-teman dalam kelompok" required></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Tipe Pertanyaan</label>
        <select name="input_type" class="form-control" required>
            <option value="likert">Skala Likert (Setuju/Tidak Setuju)</option>
            <option value="category">Kategori/Fakta (Nilai, Kondisi, dll)</option>
        </select>

        <small class="text-muted">
            Likert = bobot pakar diatur sekali pada pertanyaan.
            Category = bobot pakar diatur pada setiap pilihan jawaban.
        </small>
    </div>
    <div class="mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ $nextOrder }}" required>
    </div>
    <button class="btn btn-primary">Simpan & Lanjut Tambah Pilihan Jawaban</button>
    <a href="{{ route('admin.stages.criteria.index', $stage->id) }}" class="btn btn-secondary">Batal</a>
</form>
@endsection