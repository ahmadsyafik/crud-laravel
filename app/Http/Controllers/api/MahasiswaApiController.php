<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaApiController extends Controller
{
    public function index()
    {
        return response()->json(Mahasiswa::all());
    }

    public function store(Request $request)
    {
        $data = Mahasiswa::create($request->all());

        return response()->json([
            'message' => 'Data berhasil ditambah',
            'data' => $data
        ], 201);
    }

    public function show($id)
    {
        return response()->json(Mahasiswa::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $mhs->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $mhs
        ]);
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}