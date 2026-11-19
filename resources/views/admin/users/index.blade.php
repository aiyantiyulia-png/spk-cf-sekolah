@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Akun Siswa</h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="jurusan" class="form-control">
            <option value="">-- Semua Jurusan --</option>
            <option value="rpl" {{ request('jurusan') == 'rpl' ? 'selected' : '' }}>RPL</option>
            <option value="tpm" {{ request('jurusan') == 'tpm' ? 'selected' : '' }}>TPM</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Cari</button>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th><th>Email</th><th>Jurusan</th><th>Riwayat</th><th>Status</th><th style="width:220px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td><span class="badge bg-info">{{ strtoupper($user->jurusan ?? '-') }}</span></td>
            <td>{{ $user->assessments_count }} kali isi</td>
            <td>
                @if($user->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.users.toggle-active', $user->id) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen? Hanya bisa jika belum ada riwayat.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada siswa terdaftar.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $users->links('pagination::bootstrap-5') }}
@endsection