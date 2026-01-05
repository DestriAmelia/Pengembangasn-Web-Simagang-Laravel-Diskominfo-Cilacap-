@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Siswa Menunggu Persetujuan</h2>

    {{-- 🔔 Pesan sukses atau error --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-striped mt-3 align-middle">
        <thead>
            <tr>
                <th>Username</th>
                <th>Role</th>
                <th>Status Data</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pending as $p)
                <tr>
                    <td>{{ $p->username }}</td>
                    <td>{{ ucfirst($p->role) }}</td>
                    <td>
                        @if ($p->id_sertifikat)
                            <span class="badge bg-success">Data Lengkap</span>
                        @else
                            <span class="badge bg-secondary">Belum Diisi</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('mentor.fillData', $p->id) }}" class="btn btn-primary btn-sm">
                                Isi Data
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada siswa menunggu persetujuan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

