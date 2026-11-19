@extends('layouts.admin')

@section('content')
<h3>Edit Akun Siswa</h3>
<form method="POST" action="{{ route('admin.users.update', $user->id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Password Baru (kosongkan jika tidak diubah)</label>
        <input type="password" name="password" class="form-control" minlength="8">
    </div>
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan" class="form-control" required>
            <option value="rpl" {{ $user->jurusan == 'rpl' ? 'selected' : '' }}>RPL</option>
            <option value="tpm" {{ $user->jurusan == 'tpm' ? 'selected' : '' }}>TPM</option>
        </select>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection