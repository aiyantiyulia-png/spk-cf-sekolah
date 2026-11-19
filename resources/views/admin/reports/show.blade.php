@extends('layouts.admin')

@section('content')
<h3>Detail Riwayat — {{ $assessment->user->name }}</h3>
<p class="text-muted">
    Level: {{ $assessment->stage->name }} &nbsp;|&nbsp;
    Diisi: {{ $assessment->submitted_at?->format('d M Y, H:i') }}
</p>

<h5 class="mt-4">Rincian Jawaban & Perhitungan CF</h5>
<div class="table-responsive">
<table class="table table-bordered">
    <thead>
        <tr>
            <th style="width:40px;">#</th>
            <th>Pertanyaan</th>
            <th>Kategori</th>
            <th>Tipe</th>
            <th>Jawaban Dipilih</th>
            <th>Rincian Bobot per Rekomendasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($breakdown as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item['criterion']->name }}</td>
            <td><span class="badge bg-info">{{ $item['criterion']->category->name }}</span></td>
            <td>{{ $item['criterion']->input_type === 'likert' ? 'Likert' : 'Kategori' }}</td>
            <td>
                {{ $item['value']->label }}
                @if($item['criterion']->input_type === 'likert')
                    <br><small class="text-muted">CF User: {{ number_format($item['value']->user_cf_value, 2) }}</small>
                @endif
            </td>
            <td>
                @foreach($item['rules'] as $rule)
                    @php $cf = $rule->mb - $rule->md; @endphp
                    <div class="small mb-1">
                        <strong>{{ $rule->recommendation->name }}</strong>:
                        MB {{ number_format($rule->mb, 2) }} − MD {{ number_format($rule->md, 2) }}
                        = CF {{ number_format($cf, 2) }}
                        @if($item['criterion']->input_type === 'likert')
                            × {{ number_format($item['value']->user_cf_value, 2) }}
                            = <strong>{{ number_format($cf * $item['value']->user_cf_value, 4) }}</strong>
                        @endif
                    </div>
                @endforeach
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

<h5 class="mt-4">Hasil Akhir per Rekomendasi</h5>
<table class="table table-bordered" style="max-width: 500px;">
    <thead>
        <tr><th>Rekomendasi</th><th>Nilai CF Akhir</th><th>Persentase</th></tr>
    </thead>
    <tbody>
        @foreach($assessment->results->sortByDesc('cf_value') as $result)
        <tr>
            <td>{{ $result->recommendation->name }}</td>
            <td>{{ number_format($result->cf_value, 4) }}</td>
            <td>{{ number_format($result->cf_value * 100, 2) }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="narrative-box mt-3">
    <strong>Kenapa persentasenya bisa besar-besar (mendekati 100%)?</strong><br>
    Nilai CF digabung berurutan pakai rumus <em>CF_lama + CF_baru × (1 − CF_lama)</em>. Sifat rumus ini: makin banyak jawaban yang digabung, hasilnya makin mendekati 100%, meskipun tiap jawaban individunya kecil — ini disebut efek "saturasi". Urutan rekomendasi (mana yang tertinggi) tetap valid mencerminkan kecenderungan jawaban siswa, tapi angka persentasenya sendiri wajar mendekati 100% kalau soalnya banyak (di atas 30-40 pertanyaan). Kalau ingin jarak persentase antar rekomendasi lebih lebar/jelas, itu bisa disesuaikan lewat revisi bobot MB/MD di data soal, bukan lewat kode sistem.
</div>

<a href="{{ route('admin.reports.index') }}" class="btn btn-secondary mt-3">← Kembali ke Rekap</a>
@endsection