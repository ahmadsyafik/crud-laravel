<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();                              // bigint auto increment primary key
            $table->string('nim', 20)->unique();       // NIM unik
            $table->string('nama', 100);               // Nama lengkap
            $table->string('jurusan', 100);            // Jurusan/prodi
            $table->integer('angkatan');               // Tahun masuk
            $table->string('email')->unique();         // Email unik
            $table->string('no_hp', 15)->nullable();   // Nomor HP, boleh kosong
            $table->timestamps();                      // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
