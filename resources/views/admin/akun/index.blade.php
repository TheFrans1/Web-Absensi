@extends('layouts.admin')

@section('title', 'Kelola Akun Karyawan')
@section('page-title', 'Kelola Akun Karyawan')

@section('page-actions')
    <a href="{{ route('admin.akun.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Karyawan Baru
    </a>
@endsection

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Username</th>
                        <th scope="col">Jabatan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $user->nama }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->jabatan }}</td>
                            
                            <td>
                                @if ($user->status == 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>
                            
                            <td>
                                <a href="{{ route('admin.akun.edit', $user->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                
                                <form action="{{ route('admin.akun.reset', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin me-reset password karyawan ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm" title="Reset Password">
                                        <i class="bi bi-key-fill"></i>
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.akun.toggle', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin mengubah status akun ini?');">
                                    @csrf
                                    <button type="submit" 
                                            class="btn {{ $user->status == 'aktif' ? 'btn-danger' : 'btn-success' }} btn-sm" 
                                            title="{{ $user->status == 'aktif' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                        
                                        <i class="bi {{ $user->status == 'aktif' ? 'bi-slash-circle-fill' : 'bi-check-circle-fill' }}"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data karyawan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection