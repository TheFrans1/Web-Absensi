<?php

// File: ..._create_jadwal_kerja_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel ini menentukan jam kerja default untuk tiap hari
        Schema::create('jadwal_kerja', function (Blueprint $table) {
            $table->id();
            // Nama hari: Senin, Selasa, Rabu, ...
            $table->string('hari', 20); 
            // Jam masuk default
            $table->time('jam_masuk'); 
            // Jam keluar default
            $table->time('jam_keluar'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kerja');
    }
};