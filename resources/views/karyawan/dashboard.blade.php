@extends('layouts.karyawan')

@section('title', 'Dashboard Karyawan')
@section('page-title', 'Dashboard')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="alert alert-info">
        <h4 class="alert-heading">Selamat Datang, {{ Auth::user()->nama }}!</h4>
        <p>Ini adalah halaman dashboard absensi Anda.</p>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Absensi Hari Ini</h5>
                    <p class="text-muted">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                    
                    <button class="btn btn-primary btn-lg" disabled>
                        <i class="bi bi-camera-fill"></i> Ambil Absen Masuk (TODO)
                    </button>
                    <br><br>
                    <button class="btn btn-secondary btn-lg" disabled>
                        <i class="bi bi-box-arrow-right"></i> Ambil Absen Keluar (TODO)
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    Aksi Cepat
                </div>
                <div class="card-body text-center">
                    <p>Tidak bisa hadir hari ini?</p>
                    <a href="{{ route('karyawan.izin.create') }}" class="btn btn-warning btn-lg">
                        <i class="bi bi-journal-plus"></i> Buat Pengajuan Izin/Sakit
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection