@extends('layouts.admin')

@section('content')
<h3>Edit Rekomendasi</h3>
<form method="POST" action="{{ route('admin.recommendations.update', $recommendation->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Rekomendasi</label>
        <input type="text" name="name" class="form-control" value="{{ $recommendation->name }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ $recommendation->description }}</textarea>
    </div>
    <p class="text-muted small">Kode sistem: <code>{{ $recommendation->code }}</code> (tidak bisa diubah, dipakai internal sistem)</p>
    <button class="btn btn-primary">Update</button>
    <hr class="mt-4">
    <h6>Dipakai di Level:</h6>
    @forelse($recommendation->stages as $stage)
        <span class="badge bg-info me-1">{{ $stage->name }}</span>
    @empty
        <p class="text-muted small">Belum dipakai di Level manapun. Atur lewat menu Levels → Edit Level yang bersangkutan.</p>
    @endforelse
    <a href="{{ route('admin.recommendations.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection