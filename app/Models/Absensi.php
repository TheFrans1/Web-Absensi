<?php
// File: app/Models/Absensi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // Nama tabel-nya 'absensi'
    protected $table = 'absensi';

    // Izinkan Mass Assignment
    protected $guarded = [];

    /**
     * Relasi: Satu data Absensi dimiliki oleh SATU User.
     */
    public function user()
    {
        // Ini adalah relasi 'belongsTo' (milik)
        // 'user_id' di tabel 'absensi' merujuk ke 'id' di tabel 'users'
        return $this->belongsTo(User::class);
    }
}