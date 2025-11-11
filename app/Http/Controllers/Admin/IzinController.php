<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Izin; 

class IzinController extends Controller
{
    /**
     * Menampilkan halaman approval izin (Pending & Riwayat).
     * Filter tanggal sudah DITAMBAHKAN.
     */
    public function index(Request $request)
    {
        // =======================================================
        // DATA 1: UNTUK TABEL PENGAJUAN (PENDING)
        // =======================================================
        $izinPending = Izin::with('user')
                            ->where('status_approval', 'Pending')
                            ->orderBy('tanggal_pengajuan', 'asc')
                            ->get();

        
        // =======================================================
        // DATA 2: UNTUK TABEL RIWAYAT (DENGAN FILTER EFEKTIF)
        // =======================================================
        
        $queryRiwayat = Izin::with('user')
                            ->whereIn('status_approval', ['Disetujui', 'Ditolak']);

        // --- Terapkan Filter ---

        // Filter 1: Berdasarkan Nama Karyawan
        if ($request->filled('search')) {
            $queryRiwayat->whereHas('user', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        // Filter 2: Berdasarkan Jenis (Izin/Sakit)
        if ($request->filled('filter_jenis')) {
            $queryRiwayat->where('jenis', $request->filter_jenis);
        }

        // Filter 3: Berdasarkan Status (Disetujui/Ditolak)
        if ($request->filled('filter_status')) {
            $queryRiwayat->where('status_approval', $request->filter_status);
        }
        
        // =======================================================
        // == FILTER 4: Berdasarkan TANGGAL DIAJUKAN (Baru) ==
        // =======================================================
        if ($request->filled('filter_tanggal')) {
            // Cari yang tanggal pengajuannya SAMA DENGAN tanggal yang diinput
            $queryRiwayat->whereDate('tanggal_pengajuan', $request->filter_tanggal);
        }
        
        // --- Ambil Hasil Akhir ---
        $izinRiwayat = $queryRiwayat->orderBy('tanggal_pengajuan', 'desc')
                                    ->paginate(10)
                                    ->appends($request->query());


        // 3. Kirim kedua set data ke view
        return view('admin.izin.index', [
            'izinPending' => $izinPending,
            'izinRiwayat' => $izinRiwayat,
        ]);
    }

    /**
     * Menyetujui pengajuan izin.
     */
    public function setujui(Izin $izin)
    {
        $izin->update(['status_approval' => 'Disetujui']);
        
        // TODO: Update tabel absensi
        
        return redirect()->route('admin.izin.index')
                         ->with('success', 'Pengajuan izin telah DISETUJUI.');
    }

    /**
     * Menolak pengajuan izin.
     */
    public function tolak(Izin $izin)
    {
        $izin->update(['status_approval' => 'Ditolak']);

        return redirect()->route('admin.izin.index')
                         ->with('success', 'Pengajuan izin telah DITOLAK.');
    }
}