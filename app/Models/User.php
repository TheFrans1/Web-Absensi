<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
// File: app/Models/User.php

// ... (di dalam class User)

// Relasi: Satu User punya BANYAK data absensi
public function absensi()
{
    return $this->hasMany(Absensi::class);
}

// Relasi: Satu User punya BANYAK data izin
public function izin()
{
    return $this->hasMany(Izin::class);
}

// ... (tambahkan juga 'fillable' agar aman)
protected $fillable = [
    'nama',
    'username',
    'password',
    'jabatan',
    'foto',
    'role',
    'status',
    'status',
];

// Sembunyikan password saat di-serialize
protected $hidden = [
    'password',
    'remember_token',
];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
