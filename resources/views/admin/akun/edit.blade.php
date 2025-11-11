@extends('layouts.admin')

@section('title', 'Edit Akun Karyawan')
@section('page-title')
    Edit Akun: {{ $user->nama }}
@endsection

@section('content')
<div class="card shadow">
    <div class="card-body">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.akun.update', $user->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menyimpan perubahan ini?');">
            @csrf @method('PUT') <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
            </div>
            
            <div class="mb-3">
                <label for="username" class="form-label">Username (untuk login)</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="text" class="form-control" value="********" disabled readonly>
                <small class="form-text text-muted">Password hanya bisa diubah melalui tombol "Reset Password" di halaman utama.</small>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.akun.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Update Akun</button>
            </div>
        </form>

    </div>
</div>
@endsection