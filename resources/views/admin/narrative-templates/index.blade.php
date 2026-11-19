@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Template Narasi</h3>
    <a href="{{ route('admin.narrative-templates.create') }}" class="btn btn-primary">+ Tambah Template</a>
</div>

@foreach([
    'opening' => 'Opening (Pembuka, per rekomendasi)',
    'reflection' => 'Reflection (Refleksi diri, generik)',
    'strength' => 'Strength (Kekuatan, generik)',
    'challenge' => 'Challenge (Tantangan, generik)',
    'future' => 'Future (Langkah ke depan, per rekomendasi)',
    'motivation' => 'Motivation (Dorongan, generik)',
    'closing' => 'Closing (Penutup, generik)',
] as $type => $label)
<h5 class="mt-4">{{ $label }}</h5>
<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Khusus Rekomendasi</th>
                <th class="text-wrap-cell">Isi Kalimat</th>
                <th>Status</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($templates[$type] ?? [] as $template)
            <tr>
                <td>
                    @if($template->recommendation)
                        <span class="badge bg-info text-dark">{{ $template->recommendation->name }}</span>
                    @else
                        <span class="badge bg-secondary">Umum (semua)</span>
                    @endif
                </td>
                <td>{{ $template->content }}</td>
                <td>
                    @if($template->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.narrative-templates.edit', $template->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.narrative-templates.destroy', $template->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus template ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada template.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endforeach
@endsection