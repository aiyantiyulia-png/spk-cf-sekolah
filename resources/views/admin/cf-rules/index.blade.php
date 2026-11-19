@extends('layouts.admin')

@section('content')
<h3>Semua Pilihan Jawaban & Status Bobot CF</h3>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Level</th>
            <th>Pertanyaan</th>
            <th>Pilihan Jawaban</th>
            <th>Status Bobot</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($values as $value)
        <tr>
            <td>{{ $value->criterion->stage->name }}</td>
            <td>{{ $value->criterion->name }}</td>
            <td>{{ $value->label }}</td>

            @if($value->criterion->input_type === 'likert')
                @php $configured = $value->criterion->cfRules->count() > 0; @endphp
                <td>
                    @if($configured)
                        <span class="badge bg-success">Sudah Diatur (Bobot Pertanyaan)</span>
                    @else
                        <span class="badge bg-danger">Belum Diatur</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.criteria.cf.edit', $value->criterion_id) }}" class="btn btn-sm btn-outline-primary">Atur</a>
                </td>
            @else
                <td>
                    @if($value->cfRules->count() > 0)
                        <span class="badge bg-success">Sudah Diatur ({{ $value->cfRules->count() }} rekomendasi)</span>
                    @else
                        <span class="badge bg-danger">Belum Diatur</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.cf-rules.edit', $value->id) }}" class="btn btn-sm btn-outline-primary">Atur</a>
                </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
@endsection