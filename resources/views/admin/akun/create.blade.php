@extends('layouts.admin')

@section('title', 'Tambah Akun Karyawan')
@section('page-title', 'Tambah Akun Karyawan Baru')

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

        <form action="{{ route('admin.akun.store') }}" method="POST">
            @csrf <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
            </div>
            
            <div class="mb-3">
                <label for="username" class="form-label">Username (untuk login)</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ old('jabatan') }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password Default</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.akun.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Akun</button>
            </div>
        </form>

    </div>
</div>
@endsection