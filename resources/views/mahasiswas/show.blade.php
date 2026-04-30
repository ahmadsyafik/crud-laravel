@extends('layouts.app')
@section('title', 'Detail Mahasiswa')

@section('content')

<div class="page-title">Detail Mahasiswa</div>
<div class="page-subtitle">Informasi lengkap data mahasiswa.</div>

<div class="card">
    <div class="card-header">
        <h2>{{ $mahasiswa->nama }}</h2>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('mahasiswas.edit', $mahasiswa->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
            <a href="{{ route('mahasiswas.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>
    <div class="card-body">

        <table class="detail-table">
            <tr>
                <td>NIM</td>
                <td><span class="badge badge-blue">{{ $mahasiswa->nim }}</span></td>
            </tr>
            <tr>
                <td>Nama Lengkap</td>
                <td><strong>{{ $mahasiswa->nama }}</strong></td>
            </tr>
            <tr>
                <td>Jurusan / Prodi</td>
                <td>{{ $mahasiswa->jurusan }}</td>
            </tr>
            <tr>
                <td>Angkatan</td>
                <td><span class="badge badge-green">{{ $mahasiswa->angkatan }}</span></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><a href="mailto:{{ $mahasiswa->email }}" style="color:#3498db;">{{ $mahasiswa->email }}</a></td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td>{{ $mahasiswa->no_hp ?? '<em style="color:#aaa;">Tidak diisi</em>' }}</td>
            </tr>
            <tr>
                <td>Terdaftar</td>
                <td>{{ $mahasiswa->created_at->format('d M Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Terakhir Diubah</td>
                <td>{{ $mahasiswa->updated_at->format('d M Y, H:i') }} WIB</td>
            </tr>
        </table>

        <div style="margin-top:20px;padding-top:16px;border-top:1px solid #eee;display:flex;gap:10px;">
            <a href="{{ route('mahasiswas.edit', $mahasiswa->id) }}" class="btn btn-warning">✏️ Edit Data</a>

            {{-- DELETE --}}
            <form method="POST" action="{{ route('mahasiswas.destroy', $mahasiswa->id) }}"
                  onsubmit="return confirm('Yakin ingin menghapus data {{ $mahasiswa->nama }}? Tindakan ini tidak bisa dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑️ Hapus Data</button>
            </form>
        </div>

    </div>
</div>

@endsection
