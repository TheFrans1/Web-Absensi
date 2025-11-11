<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Izin;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IzinController extends Controller
{
    /**
     * ==========================================================
     * == FUNGSI BARU UNTUK MELIHAT RIWAYAT ==
     * ==========================================================
     * Menampilkan halaman riwayat pengajuan izin milik user.
     */
    public function index()
    {
        // Ambil ID user yang sedang login
        $userId = Auth::id();

        // Ambil data izin HANYA milik user tsb, urutkan dari yg terbaru
        $riwayatIzin = Izin::where('user_id', $userId)
                           ->orderBy('tanggal_pengajuan', 'desc')
                           ->get();
        
        // Tampilkan view dan kirim data
        return view('karyawan.izin.riwayat', compact('riwayatIzin'));
    }

    /**
     * Menampilkan form untuk membuat pengajuan izin.
     */
    public function create()
    {
        return view('karyawan.izin.create');
    }

    /**
     * Menyimpan pengajuan izin baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate(
            [
                'jenis' => 'required|in:Izin,Sakit',
                'tanggal_mulai' => 'required|date_format:d/m/Y',
                'tanggal_selesai' => 'required|date_format:d/m/Y|after_or_equal:tanggal_mulai',
                'keterangan' => 'required|string',
                'file_bukti' => 'required|file|mimes:pdf,jpg,png,jpeg|max:2048',
            ],
            [
                'jenis.required' => 'Jenis pengajuan wajib dipilih.',
                'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
                'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
                'keterangan.required' => 'Keterangan (alasan) wajib diisi.',
                'file_bukti.required' => 'File bukti wajib di-upload.',
                'file_bukti.mimes' => 'Format file bukti tidak valid. Harap upload file PDF, JPG, atau PNG.',
                'file_bukti.max'   => 'Ukuran file bukti terlalu besar (maksimal 2MB).', 
                'tanggal_selesai.after_or_equal' => 'Tanggal Selesai tidak boleh kurang dari Tanggal Mulai.', 
            ]
        );

        // 2. Handle File Upload
        $user = Auth::user();
        $fileName = time() . '_' . $user->username . '.' . $request->file_bukti->extension();
        $request->file_bukti->storeAs('public/surat_izin', $fileName);

        // 3. Simpan data ke database
        Izin::create([
            'user_id' => $user->id,
            'jenis' => $request->jenis,
            'tanggal_mulai' => Carbon::createFromFormat('d/m/Y', $request->tanggal_mulai)->format('Y-m-d'),
            'tanggal_selesai' => Carbon::createFromFormat('d/m/Y', $request->tanggal_selesai)->format('Y-m-d'),
            'keterangan' => $request->keterangan,
            'file_bukti' => $fileName, 
            'status_approval' => 'Pending',
            'tanggal_pengajuan' => now(),
        ]);

        // 4. Redirect kembali ke dashboard dengan pesan sukses
        return redirect()->route('karyawan.dashboard')
                         ->with('success', 'Pengajuan izin/sakit Anda telah berhasil dikirim dan menunggu persetujuan.');
    }
}