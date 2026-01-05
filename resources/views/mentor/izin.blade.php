@extends('layouts.app')

@section('title', 'Daftar Izin Siswa')

@section('content')
<div class="container py-5">
    <h2 class="dashboard-header mb-4">Daftar Izin Siswa</h2>

<table class="table table-striped table-bordered" id="izin-table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($izin as $item)
        <tr>
            <td>{{ $item->sertifikat->nama_lengkap ?? '-' }}</td>
            <td>{{ $item->date?->format('d-m-Y') }}</td>
            <td>{{ $item->notes ?? '-' }}</td>

            <td>
                @if(($item->approved_status ?? 'pending') === 'pending')
                    <!-- APPROVE -->
                    <form action="{{ route('mentor.izin.approve', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button class="btn btn-success btn-sm"
                            onclick="return confirm(`Setujui izin {{ $item->sertifikat->nama_lengkap ?? '' }}?`)"
                        >Approve</button>
                    </form>

                    <!-- REJECT -->
                    <form action="{{ route('mentor.izin.reject', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm(`Tolak izin {{ $item->sertifikat->nama_lengkap ?? '' }}?`)"
                        >Reject</button>
                    </form>
                @else
                    <span class="badge {{ ($item->approved_status === 'approved') ? 'bg-success' : 'bg-danger' }}">
                        {{ ucfirst($item->approved_status) }}
                    </span>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
