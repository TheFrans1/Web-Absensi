<?php
// File: app/Models/JadwalKerja.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKerja extends Model
{
    use HasFactory;

    // Nama tabel-nya 'jadwal_kerja'
    protected $table = 'jadwal_kerja';

    // Izinkan Mass Assignment
    protected $guarded = [];
}