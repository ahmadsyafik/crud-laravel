@extends('layouts.app')
@section('title', 'Edit Mahasiswa')

@section('content')

<div class="page-title">Edit Mahasiswa</div>
<div class="page-subtitle">Ubah data mahasiswa: <strong>{{ $mahasiswa->nama }}</strong></div>

<div class="card">
    <div class="card-header">
        <h2>Form Edit Mahasiswa</h2>
        <a href="{{ route('mahasiswas.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>
    <div class="card-body">

        {{--
            Form UPDATE:
            - method POST (HTML hanya support GET & POST)
            - @method('PUT') → Laravel mengubah menjadi PUT request
            - action → route mahasiswas.update dengan id mahasiswa
        --}}
        <form method="POST" action="{{ route('mahasiswas.update', $mahasiswa->id) }}">
            @csrf
            @method('PUT')

            <div class="form-row">
                {{-- NIM --}}
                <div class="form-group">
                    <label for="nim">NIM <span style="color:red">*</span></label>
                    <input type="text" id="nim" name="nim"
                           class="form-control @error('nim') is-invalid @enderror"
                           value="{{ old('nim', $mahasiswa->nim) }}"
                           maxlength="20" required>
                    @error('nim')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama --}}
                <div class="form-group">
                    <label for="nama">Nama Lengkap <span style="color:red">*</span></label>
                    <input type="text" id="nama" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $mahasiswa->nama) }}"
                           maxlength="100" required>
                    @error('nama')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                {{-- Jurusan --}}
                <div class="form-group">
                    <label for="jurusan">Jurusan / Prodi <span style="color:red">*</span></label>
                    <select id="jurusan" name="jurusan"
                            class="form-control @error('jurusan') is-invalid @enderror" required>
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach(['Teknik Informatika','Sistem Informasi','Manajemen Informatika','Teknik Komputer','Ilmu Komputer'] as $j)
                            {{--
                                old('jurusan', $mahasiswa->jurusan) → pakai nilai lama jika ada validasi error,
                                jika tidak pakai nilai dari database
                            --}}
                            <option value="{{ $j }}" {{ old('jurusan', $mahasiswa->jurusan) == $j ? 'selected' : '' }}>
                                {{ $j }}
                            </option>
                        @endforeach
                    </select>
                    @error('jurusan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Angkatan --}}
                <div class="form-group">
                    <label for="angkatan">Angkatan <span style="color:red">*</span></label>
                    <select id="angkatan" name="angkatan"
                            class="form-control @error('angkatan') is-invalid @enderror" required>
                        <option value="">-- Pilih Angkatan --</option>
                        @for($y = date('Y'); $y >= 2018; $y--)
                            <option value="{{ $y }}" {{ old('angkatan', $mahasiswa->angkatan) == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                    @error('angkatan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                {{-- Email --}}
                <div class="form-group">
                    <label for="email">Email <span style="color:red">*</span></label>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $mahasiswa->email) }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- No HP --}}
                <div class="form-group">
                    <label for="no_hp">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $mahasiswa->no_hp) }}"
                           maxlength="15">
                    @error('no_hp')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <span class="form-text">Opsional</span>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-warning">💾 Update Data</button>
                <a href="{{ route('mahasiswas.show', $mahasiswa->id) }}" class="btn btn-secondary">Batal</a>
            </div>

        </form>
    </div>
</div>

@endsection
