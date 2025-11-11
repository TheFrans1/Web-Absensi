@extends('layouts.admin')

@section('title', 'Kelola Surat Izin & Sakit')
@section('page-title', 'Kelola Surat Izin & Sakit')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="card shadow">
    <div class="card-header">
        <h5 class="m-0">Daftar Pengajuan Surat (Menunggu Persetujuan)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama Karyawan</th>
                        <th scope="col">Tgl. Diajukan</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Tanggal Izin</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col">File Bukti</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($izinPending as $izin)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $izin->user->nama ?? 'User Dihapus' }}</td>
                            <td>{{ \Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d F Y') }}</td>
                            <td>
                                @if ($izin->jenis == 'Izin')
                                    <span class="badge bg-info">Izin</span>
                                @else
                                    <span class="badge bg-warning text-dark">Sakit</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d F Y') }} - {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d F Y') }}</td>
                            <td>{{ $izin->keterangan }}</td>
                            
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ asset('storage/surat_izin/' . $izin->file_bukti) }}" class="btn btn-outline-primary" target="_blank" title="Lihat File">
                                        <i class="bi bi-eye-fill"></i> Lihat
                                    </a>
                                    <a href="{{ asset('storage/surat_izin/' . $izin->file_bukti) }}" class="btn btn-outline-secondary" title="Unduh File" download>
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </td>
                            
                            <td>
                                <form action="{{ route('admin.izin.setujui', $izin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin MENYETUJUI pengajuan ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Setujui">
                                        <i class="bi bi-check-lg"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.izin.tolak', $izin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin MENOLAK pengajuan ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" title="Tolak">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada pengajuan izin yang menunggu persetujuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card shadow mt-4">
    <div class="card-header">
        <h5 class="m-0">Riwayat Pengajuan Surat (Disetujui/Ditolak)</h5>
    </div>
    <div class="card-body">
    
        <form action="{{ route('admin.izin.index') }}" method="GET" class="card card-body mb-3" style="background-color: #f8f9fa;">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Nama Karyawan</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Cari nama..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label for="filter_jenis" class="form-label">Jenis</label>
                    <select name="filter_jenis" id="filter_jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="Izin" {{ request('filter_jenis') == 'Izin' ? 'selected' : '' }}>Izin</option>
                        <option value="Sakit" {{ request('filter_jenis') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filter_status" class="form-label">Status</label>
                    <select name="filter_status" id="filter_status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Disetujui" {{ request('filter_status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="Ditolak" {{ request('filter_status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter_tanggal" class="form-label">Tgl. Diajukan</label>
                    <input type="text" name="filter_tanggal" id="filter_tanggal" class="form-control datepicker-dmy" placeholder="dd/mm/yyyy" value="{{ request('filter_tanggal') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 me-2">Cari</button>
                    <a href="{{ route('admin.izin.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </div>
        </form>
    
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-secondary">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama Karyawan</th>
                        <th scope="col">Tgl. Diajukan</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Tanggal Izin</th>
                        <th scope="col">File Bukti</th>
                        <th scope="col">Status</th> 
                    </tr>
                </thead>
                <tbody>
                    @forelse ($izinRiwayat as $izin)
                        <tr>
                            <th scope="row">{{ $izinRiwayat->firstItem() + $loop->index }}</th>
                            <td>{{ $izin->user->nama ?? 'User Dihapus' }}</td>
                            <td>{{ \Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d F Y') }}</td>
                            <td>
                                @if ($izin->jenis == 'Izin')
                                    <span class="badge bg-info">Izin</span>
                                @else
                                    <span class="badge bg-warning text-dark">Sakit</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d F Y') }} - {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d F Y') }}</td>
                            
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ asset('storage/surat_izin/' . $izin->file_bukti) }}" class="btn btn-outline-primary" target="_blank" title="Lihat File">
                                        <i class="bi bi-eye-fill"></i> Lihat
                                    </a>
                                    <a href="{{ asset('storage/surat_izin/' . $izin->file_bukti) }}" class="btn btn-outline-secondary" title="Unduh File" download>
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </td>
                            
                            <td>
                                @if ($izin->status_approval == 'Disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif ($izin->status_approval == 'Ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Tidak ada data riwayat pengajuan (atau tidak ditemukan).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-end">
            {{ $izinRiwayat->links() }}
        </div>
    </div>
</div>

@endsection