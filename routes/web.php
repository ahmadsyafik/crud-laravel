<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Redirect root ke daftar mahasiswa
Route::get('/', fn() => redirect()->route('mahasiswas.index'));

// Resource route = otomatis buat 7 route CRUD:
// GET    /mahasiswas           → index
// GET    /mahasiswas/create    → create
// POST   /mahasiswas           → store
// GET    /mahasiswas/{id}      → show
// GET    /mahasiswas/{id}/edit → edit
// PUT    /mahasiswas/{id}      → update
// DELETE /mahasiswas/{id}      → destroy
Route::resource('mahasiswas', MahasiswaController::class);
