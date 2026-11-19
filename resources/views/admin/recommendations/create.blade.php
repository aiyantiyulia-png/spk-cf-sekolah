@extends('layouts.admin')

@section('content')
<h3>Tambah Rekomendasi Baru</h3>
<form method="POST" action="{{ route('admin.recommendations.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Rekomendasi</label>
        <input type="text" name="name" class="form-control" placeholder="Contoh: Teknik Informatika" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.recommendations.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection