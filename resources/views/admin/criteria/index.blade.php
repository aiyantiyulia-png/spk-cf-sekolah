@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3>Pertanyaan - {{ $stage->name }}</h3>
        <small class="text-muted">Total: {{ $criteria->count() }} pertanyaan</small>
    </div>
    <a href="{{ route('admin.stages.criteria.create', $stage->id) }}" class="btn btn-primary">+ Tambah Pertanyaan</a>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th style="width: 60px;">Urutan</th>
            <th>Kategori</th>
            <th>Pertanyaan</th>
            <th style="width: 100px;">Jml Pilihan</th>
            <th style="width: 90px;">Status</th>
            <th style="width: 150px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($criteria as $criterion)
        <tr>
            <td>{{ $criterion->order }}</td>
            <td><span class="badge bg-info text-dark">{{ $criterion->category->name }}</span></td>
            <td>{{ $criterion->name }}</td>
            <td>{{ $criterion->values->count() }}</td>
            <td>
                @if($criterion->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.criteria.edit', $criterion->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.criteria.destroy', $criterion->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pertanyaan ini beserta semua pilihan jawabannya?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('admin.stages.index') }}" class="btn btn-secondary mt-2">← Kembali ke Daftar Level</a>
@endsection