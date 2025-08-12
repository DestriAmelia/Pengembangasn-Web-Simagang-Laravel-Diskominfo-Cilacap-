@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
<style>
    /* Reset container padding for full-width design */
    .container {
        padding-right: 0;
        padding-left: 0;
        max-width: 1240px;
    }

    /* Modern dashboard header */
    .dashboard-header {
        font-size: 1.75rem;
        font-weight: 600;
        color: #f8f9fa;
        margin-bottom: 1.5rem;
        text-align: center;
        margin-top: 2rem;
        letter-spacing: 0.5px;
    }

    /* Card styling */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .card:hover {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #4f46e5, #3b82f6);
        color: white;
        font-weight: 600;
        text-align: center;
        padding: 1.25rem;
        border-bottom: none;
        letter-spacing: 0.5px;
    }

    .card-header h4 {
        margin: 0;
        font-size: 1.25rem;
    }

    .card-body {
        padding: 1.5rem;
        background-color: #fff;
    }

    /* Form styling */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        color: #4b5563;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .form-control, .form-select {
        display: block;
        width: 100%;
        padding: 0.75rem;
        font-size: 0.9rem;
        font-weight: 400;
        line-height: 1.5;
        color: #1f2937;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        outline: none;
    }

    /* Button styling */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.75rem 1rem;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn i {
        font-size: 0.9rem;
    }

    .btn-primary { 
        background-color: #4f46e5;
        border-color: #4f46e5;
    }
    
    .btn-primary:hover {
        background-color: #4338ca;
        border-color: #4338ca;
    }
    
    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
    
    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #5a6268;
    }
    
    .btn-warning {
        background-color: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }
    
    .btn-warning:hover {
        background-color: #d97706;
        border-color: #d97706;
    }

    /* Responsive styles */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.25rem;
        }
        
        .form-control, .form-select {
            padding: 0.6rem;
            font-size: 0.85rem;
        }
        
        .btn {
            padding: 0.6rem 0.9rem;
            font-size: 0.85rem;
        }
    }
</style>

<h3 class="dashboard-header">Sistem Penilaian</h3>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Penilaian</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="aspek" class="form-label">Aspek Penilaian</label>
                            <input type="text" class="form-control" id="aspek" name="aspek"
                                value="{{ old('aspek', $penilaian->aspek) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="id_sertifikat" class="form-label">Sertifikat</label>
                            <select name="id_sertifikat" id="id_sertifikat" class="form-select" required>
                                @foreach ($sertifikats as $sertifikat)
                                    <option value="{{ $sertifikat->id_sertifikat }}"
                                        {{ $penilaian->id_sertifikat == $sertifikat->id_sertifikat ? 'selected' : '' }}>
                                        {{ $sertifikat->no_sertifikat }} - {{ $sertifikat->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nilai" class="form-label">Nilai</label>
                            <input type="number" class="form-control" id="nilai" name="nilai"
                                value="{{ old('nilai', $penilaian->nilai) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="ket" class="form-label">Keterangan Nilai</label>
                            <select class="form-select" id="ket" name="ket" required>
                                <option value="">Pilih Keterangan</option>
                                @foreach (['A', 'AB', 'B', 'BC', 'C', 'D', 'E'] as $grade)
                                    <option value="{{ $grade }}" {{ old('ket', $penilaian->ket) == $grade ? 'selected' : '' }}>
                                        {{ $grade }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('siswa.shownilai', $sertifikat->id_sertifikat) }}" class="btn btn-warning">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection