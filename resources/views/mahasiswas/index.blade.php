@extends('layouts.app')
@section('title', 'Daftar Mahasiswa')

@section('content')

<div class="page-title">Daftar Mahasiswa</div>
<div class="page-subtitle">Kelola data mahasiswa — tambah, edit, dan hapus.</div>

{{-- Stat Card --}}
<div class="stat-row">
    <div class="stat-card">
        <div class="num">{{ $total }}</div>
        <div class="lbl">Total Mahasiswa</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Data Mahasiswa</h2>
        <a href="{{ route('mahasiswas.create') }}" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>
    <div class="card-body">

        {{-- Search Form --}}
        <form action="{{ route('mahasiswas.index') }}" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Cari NIM, nama, atau jurusan..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
            @if(request('search'))
                <a href="{{ route('mahasiswas.index') }}">Reset</a>
            @endif
        </form>

        @if(request('search'))
            <p style="font-size:0.875rem;color:#888;margin-bottom:12px;">
                Hasil pencarian: <strong>"{{ request('search') }}"</strong> — {{ $mahasiswas->total() }} data ditemukan
            </p>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas as $i => $m)
                    <tr>
                        <td>{{ $mahasiswas->firstItem() + $i }}</td>
                        <td><span class="badge badge-blue">{{ $m->nim }}</span></td>
                        <td><strong>{{ $m->nama }}</strong></td>
                        <td>{{ $m->jurusan }}</td>
                        <td><span class="badge badge-green">{{ $m->angkatan }}</span></td>
                        <td>{{ $m->email }}</td>
                        <td>{{ $m->no_hp ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                {{-- READ / Detail --}}
                                <a href="{{ route('mahasiswas.show', $m->id) }}" class="btn btn-secondary btn-sm">Detail</a>

                                {{-- UPDATE / Edit --}}
                                <a href="{{ route('mahasiswas.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                {{-- DELETE / Hapus --}}
                                <form method="POST" action="{{ route('mahasiswas.destroy', $m->id) }}"
                                      onsubmit="return confirm('Hapus data {{ $m->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:30px;color:#888;">
                            @if(request('search'))
                                Tidak ada data yang cocok dengan pencarian "{{ request('search') }}"
                            @else
                                Belum ada data mahasiswa. <a href="{{ route('mahasiswas.create') }}">Tambah sekarang</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($mahasiswas->hasPages())
        <div class="pagination">
            {{-- Prev --}}
            @if($mahasiswas->onFirstPage())
                <span class="disabled">&laquo;</span>
            @else
                <a href="{{ $mahasiswas->previousPageUrl() }}">&laquo;</a>
            @endif

            {{-- Page Numbers --}}
            @foreach($mahasiswas->links()->elements[0] as $page => $url)
                @if($mahasiswas->currentPage() == $page)
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next --}}
            @if($mahasiswas->hasMorePages())
                <a href="{{ $mahasiswas->nextPageUrl() }}">&raquo;</a>
            @else
                <span class="disabled">&raquo;</span>
            @endif
        </div>
        @endif

    </div>
</div>

@endsection
