<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    /**
     * Menampilkan halaman daftar karyawan (Read).
     */
    public function index()
    {
        $users = User::where('role', 'karyawan')->get();
        return view('admin.akun.index', compact('users'));
    }

    /**
     * Menampilkan form untuk menambah karyawan baru (Create).
     */
    public function create()
    {
        // Hanya menampilkan view form
        return view('admin.akun.create');
    }

    /**
     * Menyimpan karyawan baru ke database (Create).
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users',
            'jabatan' => 'required|string|max:100',
            'password' => 'required|string|min:6',
        ]);

        // 2. Buat user baru menggunakan Model User
        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'jabatan' => $request->jabatan,
            'password' => Hash::make($request->password), // Password DI-HASH
            'role' => 'karyawan', // Otomatis set sebagai karyawan
            'status' => 'aktif', // Otomatis set sebagai aktif
        ]);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Akun karyawan baru berhasil ditambahkan.');
    }

    /**
     * Mereset password karyawan.
     */
    public function resetPassword(User $user)
    {
        $newPassword = '12345678'; // riset password

        //Update password user dengan hash
        $user->update([
            'password' => Hash::make($newPassword)
        ]);

        //Redirect kembali dengan pesan sukses
        return redirect()->route('admin.akun.index')
                         ->with('success', "Password untuk '{$user->nama}' telah di-reset menjadi '{$newPassword}'.");
    }

    /**
     * Menampilkan form edit akun karyawan.
     */
    public function edit(User $user) //edit akun karyawan
    {
        return view('admin.akun.edit', compact('user'));
    }
    
    /**
     * Mengupdate akun karyawan.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users')->ignore($user->id),
            ],
            'jabatan' => 'required|string|max:100',
        ]);

        $user->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'jabatan' => $request->jabatan,
        ]);

        return redirect()->route('admin.akun.index')
                         ->with('success', "Data akun '{$user->nama}' berhasil di-update.");
    }

    /**
     * ==============================================================
     * FUNGSI "SAKLAR" (TOGGLE) BARU DITAMBAHKAN DI SINI
     * ==============================================================
     * Mengubah status (toggle) aktif/nonaktif karyawan.
     */
    public function toggleStatus(User $user)
    {
        // 1. Tentukan status baru (kebalikan dari status sekarang)
        $newStatus = ($user->status == 'aktif') ? 'nonaktif' : 'aktif';
        
        // 2. Siapkan pesan notifikasi
        $message = ($newStatus == 'nonaktif')
                    ? "Akun '{$user->nama}' telah dinonaktifkan."
                    : "Akun '{$user->nama}' telah diaktifkan kembali.";

        // 3. Update status user
        $user->update([
            'status' => $newStatus
        ]);

        // 4. Redirect kembali dengan pesan sukses
        return redirect()->route('admin.akun.index')->with('success', $message);
    }
    
    // Fungsi "destroy()" yang lama sudah dihapus karena tidak diperlukan lagi.
}