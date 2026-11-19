@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Level</h3>
    <a href="{{ route('admin.stages.create') }}" class="btn btn-primary">+ Tambah Level</a>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Urutan</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Jumlah Pertanyaan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($stages as $stage)
        <tr>
            <td>{{ $stage->order }}</td>
            <td>{{ $stage->name }}</td>
            <td>{{ $stage->description }}</td>
            <td>
                <a href="{{ route('admin.stages.criteria.index', $stage->id) }}">
                    {{ $stage->criteria_count }} pertanyaan
                </a>
            </td>
            <td>
                @if($stage->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.stages.edit', $stage->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.stages.destroy', $stage->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus level ini? Semua data terkait ikut terhapus.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection