@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Rekomendasi</h3>
    <a href="{{ route('admin.recommendations.create') }}" class="btn btn-primary">+ Tambah Rekomendasi</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr><th>Nama</th><th>Kode</th><th>Dipakai di Level</th><th style="width:150px;">Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($recommendations as $rec)
        <tr>
            <td>{{ $rec->name }}</td>
            <td><code>{{ $rec->code }}</code></td>
            <td>{{ $rec->stages_count }} level</td>
            <td>
                <a href="{{ route('admin.recommendations.edit', $rec->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.recommendations.destroy', $rec->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus? Pastikan tidak sedang dipakai Level manapun.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection