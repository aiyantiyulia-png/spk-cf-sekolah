@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h3>Selamat Datang, {{ Auth::user()->name }} 👋</h3>
        <p class="text-muted">Yuk mulai kuisioner untuk mengetahui arah yang paling cocok untukmu.</p>
    </div>

    <div class="row mb-4">
        @forelse($activeStages as $stage)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $stage->name }}</h5>
                    <p class="card-text text-muted">{{ $stage->description }}</p>
                    <a href="{{ route('assessments.create', $stage->id) }}" class="btn btn-primary">
                        Mulai Isi Kuisioner
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning">Belum ada kuisioner yang tersedia saat ini.</div>
        </div>
        @endforelse
    </div>

    @if($nextStages->isNotEmpty())
    <hr>
    <h5 class="mt-4">Level Lanjutan yang Tersedia untukmu</h5>
    <div class="row mb-3">
        @foreach($nextStages as $stage)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $stage->name }}</h5>
                    <p class="card-text text-muted">{{ $stage->description }}</p>
                    <a href="{{ route('assessments.create', $stage->id) }}" class="btn btn-primary">Mulai Level Ini</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <hr>

    <h5 class="mt-4">Riwayat Pengisianmu</h5>

    @if($history->isEmpty())
        <p class="text-muted">Kamu belum pernah mengisi kuisioner apapun.</p>
    @else
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Level</th>
                    <th>Hasil Rekomendasi</th>
                    <th>Persentase</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($history as $item)
                @php $top = $item->results->first(); @endphp
                <tr>
                    <td>{{ $item->submitted_at?->format('d M Y, H:i') }}</td>
                    <td>{{ $item->stage->name }}</td>
                    <td>
                        @if($top)
                            <span class="badge bg-success">{{ $top->recommendation->name }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $top ? number_format($top->cf_value * 100, 2) . '%' : '-' }}</td>
                    <td>
                        <a href="{{ route('assessments.result', $item->id) }}" class="btn btn-sm btn-outline-primary">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection