@extends('layouts.admin')

@section('content')
<h3>Rekap Hasil Siswa</h3>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="stage_id" class="form-control" onchange="this.form.submit()">
            <option value="">-- Semua Level --</option>
            @foreach($stages as $stage)
                <option value="{{ $stage->id }}" {{ request('stage_id') == $stage->id ? 'selected' : '' }}>
                    {{ $stage->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama siswa..." value="{{ request('search') }}">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Cari</button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Rekap Hasil Siswa</h3>
    <form action="{{ route('admin.reports.cleanup-empty') }}" method="POST" onsubmit="return confirm('Hapus SEMUA riwayat yang hasilnya kosong/tidak lengkap?')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger btn-sm">🧹 Bersihkan Semua yang Kosong</button>
    </form>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tanggal Isi</th>
            <th>Nama Siswa</th>
            <th>Level</th>
            <th>Rekomendasi Utama</th>
            <th>Persentase</th>
            <th style="width: 150px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($assessments as $assessment)
        @php $top = $assessment->results->first(); @endphp
        <tr class="{{ !$top ? 'table-warning' : '' }}">
            <td>{{ $assessment->submitted_at?->format('d M Y, H:i') }}</td>
            <td>{{ $assessment->user->name }}</td>
            <td>{{ $assessment->stage->name }}</td>
            <td>
                @if($top)
                    <span class="badge bg-success">{{ $top->recommendation->name }}</span>
                @else
                    <span class="badge bg-danger">Tidak Lengkap / Kosong</span>
                @endif
            </td>
            <td>{{ $top ? number_format($top->cf_value * 100, 2) . '%' : '-' }}</td>
            <td>
                @if($top)
                    <a href="{{ route('admin.reports.show', $assessment->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                @endif
                <form action="{{ route('admin.reports.destroy', $assessment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus riwayat ini secara permanen?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada data pengisian.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $assessments->links('pagination::bootstrap-5') }}
@endsection