@extends('layouts.admin')

@section('content')
<h3>Edit Pertanyaan</h3>

<form method="POST" action="{{ route('admin.criteria.update', $criterion->id) }}" class="mb-4">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="criterion_category_id" class="form-control" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $criterion->criterion_category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Pertanyaan</label>
        <textarea name="name" class="form-control" rows="2" required>{{ $criterion->name }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ $criterion->order }}" required>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" class="form-check-input" {{ $criterion->is_active ? 'checked' : '' }}>
        <label class="form-check-label">Aktifkan pertanyaan ini</label>
    </div>
    <button class="btn btn-primary">Update Pertanyaan</button>
    <a href="{{ route('admin.stages.criteria.index', $criterion->stage_id) }}" class="btn btn-secondary">Selesai</a>
</form>

<hr>

<h4>Pilihan Jawaban</h4>
@if($criterion->input_type === 'likert')
    <a href="{{ route('admin.criteria.cf.edit', $criterion->id) }}" class="btn btn-sm btn-outline-primary mb-3">
        ⚖️ Atur Bobot CF Pertanyaan Ini (1x untuk semua pilihan)
    </a>
    <p class="text-muted small">Untuk tiap pilihan jawaban di bawah, cukup isi <strong>Nilai CF User</strong> (0-1), tidak perlu atur bobot per pilihan.</p>
@endif

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th style="width: 60px;">Urutan</th>
            <th>Label Jawaban</th>
            @if($criterion->input_type === 'likert')
                <th style="width: 150px;">Nilai CF User</th>
            @else
                <th style="width: 200px;">Atur Bobot CF</th>
            @endif
            <th style="width: 100px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($criterion->values as $value)
        <tr>
            <td>{{ $value->order }}</td>
            <td>{{ $value->label }}</td>
            @if($criterion->input_type === 'likert')
                <td>
                    <form action="{{ route('admin.criteria.values.update-cf', $value->id) }}" method="POST" class="d-flex gap-1">
                        @csrf @method('PUT')
                        <input type="number" step="0.01" min="0" max="1" name="user_cf_value"
                               value="{{ $value->user_cf_value }}" class="form-control form-control-sm" style="width: 80px;">
                        <button class="btn btn-sm btn-outline-success">Simpan</button>
                    </form>
                </td>
            @else
                <td>
                    <a href="{{ route('admin.cf-rules.edit', $value->id) }}" class="btn btn-sm btn-outline-primary">
                        Atur Bobot & Alasan
                    </a>
                </td>
            @endif
            <td>
                <form action="{{ route('admin.criteria.values.destroy', $value->id) }}" method="POST" onsubmit="return confirm('Hapus pilihan jawaban ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<form method="POST" action="{{ route('admin.criteria.values.store', $criterion->id) }}" class="row g-2 align-items-end">
    @csrf
    <div class="col-md-6">
        <label class="form-label">Label Jawaban Baru</label>
        <input type="text" name="label" class="form-control" placeholder="Contoh: Sangat Setuju" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Urutan</label>
        <input type="number" name="order" class="form-control" value="{{ $criterion->values->count() + 1 }}" required>
    </div>
    <div class="col-md-3">
        <button class="btn btn-success w-100">+ Tambah Jawaban</button>
    </div>
</form>
@endsection