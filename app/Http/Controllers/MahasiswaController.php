<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * READ — Tampilkan semua data mahasiswa
     * Route: GET /mahasiswas
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        // Search jika ada keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim',     'like', "%{$search}%")
                  ->orWhere('nama',  'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        $mahasiswas = $query->latest()->paginate(10)->withQueryString();
        $total      = Mahasiswa::count();

        return view('mahasiswas.index', compact('mahasiswas', 'total'));
    }

    /**
     * CREATE — Tampilkan form tambah mahasiswa
     * Route: GET /mahasiswas/create
     */
    public function create()
    {
        return view('mahasiswas.create');
    }

    /**
     * CREATE — Simpan data mahasiswa baru ke database
     * Route: POST /mahasiswas
     */
    public function store(Request $request)
    {
        // Validasi semua input
        $validated = $request->validate([
            'nim'      => 'required|string|max:20|unique:mahasiswas,nim',
            'nama'     => 'required|string|max:100',
            'jurusan'  => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:' . date('Y'),
            'email'    => 'required|email|unique:mahasiswas,email',
            'no_hp'    => 'nullable|string|max:15',
        ], [
            'nim.required'      => 'NIM wajib diisi',
            'nim.unique'        => 'NIM sudah terdaftar',
            'nama.required'     => 'Nama wajib diisi',
            'jurusan.required'  => 'Jurusan wajib diisi',
            'angkatan.required' => 'Angkatan wajib diisi',
            'email.required'    => 'Email wajib diisi',
            'email.unique'      => 'Email sudah digunakan',
        ]);

        // INSERT INTO mahasiswas (...) VALUES (...)
        Mahasiswa::create($validated);

        return redirect()->route('mahasiswas.index')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    /**
     * READ — Tampilkan detail satu mahasiswa
     * Route: GET /mahasiswas/{id}
     */
    public function show(Mahasiswa $mahasiswa)
    {
        // Laravel otomatis SELECT * FROM mahasiswas WHERE id = {id}
        // berkat Route Model Binding (parameter bernama $mahasiswa)
        return view('mahasiswas.show', compact('mahasiswa'));
    }

    /**
     * UPDATE — Tampilkan form edit mahasiswa
     * Route: GET /mahasiswas/{id}/edit
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswas.edit', compact('mahasiswa'));
    }

    /**
     * UPDATE — Simpan perubahan data ke database
     * Route: PUT /mahasiswas/{id}
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim'      => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            // unique:table,column,exceptId → boleh pakai NIM sendiri, tidak boleh NIM orang lain
            'nama'     => 'required|string|max:100',
            'jurusan'  => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:' . date('Y'),
            'email'    => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'no_hp'    => 'nullable|string|max:15',
        ], [
            'nim.required'   => 'NIM wajib diisi',
            'nim.unique'     => 'NIM sudah digunakan mahasiswa lain',
            'nama.required'  => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique'   => 'Email sudah digunakan mahasiswa lain',
        ]);

        // UPDATE mahasiswas SET ... WHERE id = ?
        $mahasiswa->update($validated);

        return redirect()->route('mahasiswas.index')
                         ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * DELETE — Hapus data mahasiswa dari database
     * Route: DELETE /mahasiswas/{id}
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        // DELETE FROM mahasiswas WHERE id = ?
        $mahasiswa->delete();

        return redirect()->route('mahasiswas.index')
                         ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
