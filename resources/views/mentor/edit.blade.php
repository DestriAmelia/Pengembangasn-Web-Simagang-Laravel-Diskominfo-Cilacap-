@extends('layouts.app')

@section('title', 'Edit Sertifikat')

@section('content')
    <div class="container py-5">
        <h2 class="dashboard-header">Edit Data Siswa / Mahasiswa PKL</h2>

        <!-- Progress Bar -->
        <div class="progress mb-4">
            <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25"
                aria-valuemin="0" aria-valuemax="100">Langkah 1 dari 4</div>
        </div>
        <form action="{{ route('mentor.update', $sertifikat->id_sertifikat) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Step 1: Data Pribadi -->
            <div id="step1" class="form-step">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Data Pribadi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control"
                                    value="{{ old('nama_lengkap', $sertifikat->nama_lengkap) }}" required>
                                @error('nama_lengkap')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" id="asal_sekolah" class="form-control"
                                    value="{{ old('asal_sekolah', $sertifikat->asal_sekolah) }}" required>
                                @error('asal_sekolah')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="nim_nis" class="form-label">NIM/NIS</label>
                                <input type="text" name="nim_nis" id="nim_nis" class="form-control"
                                    value="{{ old('nim_nis', $sertifikat->nim_nis) }}" required>
                                @error('nim_nis')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', $sertifikat->tempat_lahir) }}" required>
                                @error('tempat_lahir')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control"
                                    value="{{ old('tgl_lahir', substr($sertifikat->tgl_lahir,0,10)) }}" required>
                                @error('tgl_lahir')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="jurusan" class="form-label">Jurusan</label>
                                <input type="text" name="jurusan" id="jurusan" class="form-control"
                                    value="{{ old('jurusan', $sertifikat->jurusan) }}" required>
                                @error('jurusan')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a class="btn btn-outline-secondary" href="{{ route('mentor.index') }}">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                Lanjut <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Data Sertifikat -->
            <div id="step2" class="form-step" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Data Sertifikat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="tgl_mulai" class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-control"
                                    value="{{ old('tgl_mulai', substr($sertifikat->tgl_mulai,0,10)) }}" required>
                                @error('tgl_mulai')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="tgl_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-control"
                                    value="{{ old('tgl_selesai', substr($sertifikat->tgl_selesai,0,10)) }}" required>
                                @error('tgl_selesai')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="tgl_sertifikat" class="form-label">Tanggal Sertifikat</label>
                                <input type="date" name="tgl_sertifikat" id="tgl_sertifikat" class="form-control"
                                    value="{{ old('tgl_sertifikat', substr($sertifikat->tgl_sertifikat,0,10)) }}" required>
                                @error('tgl_sertifikat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="no_sertifikat" class="form-label">No. Sertifikat</label>
                            <input type="text" name="no_sertifikat" id="no_sertifikat" class="form-control"
                                value="{{ old('no_sertifikat', $sertifikat->no_sertifikat) }}" required>
                            @error('no_sertifikat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" onclick="previousStep(1)">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </button>
                            <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                Lanjut <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Data Pembimbing -->
            <div id="step3" class="form-step" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Data Pembimbing</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="nm_pembimbing" class="form-label">Nama Pembimbing</label>
                                <input type="text" name="nm_pembimbing" id="nm_pembimbing" class="form-control"
                                    value="{{ old('nm_pembimbing', $sertifikat->nm_pembimbing) }}" required>
                                @error('nm_pembimbing')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="nik_pembimbing" class="form-label">NIP Pembimbing</label>
                                <input type="text" name="nik_pembimbing" id="nik_pembimbing" class="form-control"
                                    value="{{ old('nik_pembimbing', $sertifikat->nik_pembimbing) }}" required>
                                @error('nik_pembimbing')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="jabatan_pembimbing" class="form-label">Jabatan Pembimbing</label>
                                <input type="text" name="jabatan_pembimbing" id="jabatan_pembimbing"
                                    class="form-control" value="{{ old('jabatan_pembimbing', $sertifikat->jabatan_pembimbing) }}" required>
                                @error('jabatan_pembimbing')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <label for="bidang" class="form-label">Bidang</label>
                                <select name="bidang" id="bidang" class="form-select" required>
                                    <option value="">Pilih Bidang</option>
                                    <option value="Bidang Informatika"
                                        {{ old('bidang', $sertifikat->bidang) == 'Bidang Informatika' ? 'selected' : '' }}>
                                        Bidang Informatika
                                    </option>
                                    <option value="Bidang Informasi dan Kepentingan Publik"
                                        {{ old('bidang', $sertifikat->bidang) == 'Bidang Informasi dan Kepentingan Publik' ? 'selected' : '' }}>
                                        Bidang Informasi dan Kepentingan Publik
                                    </option>
                                    <option value="Bidang Statistik dan Persandian"
                                        {{ old('bidang', $sertifikat->bidang) == 'Bidang Statistik dan Persandian' ? 'selected' : '' }}>
                                        Bidang Statistik dan Persandian
                                    </option>
                                </select>
                                @error('bidang')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="aprove_pembimbing" class="form-label">Status Persetujuan Pembimbing</label>
                                <select name="aprove_pembimbing" id="aprove_pembimbing" class="form-select">
                                    <option value="1"
                                        {{ old('aprove_pembimbing', $sertifikat->aprove_pembimbing) == 1 ? 'selected' : '' }}>
                                        Disetujui
                                    </option>
                                    <option value="0"
                                        {{ old('aprove_pembimbing', $sertifikat->aprove_pembimbing) == 0 ? 'selected' : '' }}>
                                        Belum Disetujui
                                    </option>
                                </select>
                                @error('aprove_pembimbing')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" onclick="previousStep(2)">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </button>
                            <button type="button" class="btn btn-primary" onclick="nextStep(4)">
                                Lanjut <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Data Kepala Dinas -->
            <div id="step4" class="form-step" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Data Kepala Dinas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nm_kadis" class="form-label">Nama Kepala Dinas</label>
                                <input type="text" name="nm_kadis" id="nm_kadis" class="form-control"
                                    value="{{ old('nm_kadis', $sertifikat->nm_kadis) }}" required>
                                @error('nm_kadis')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nip_kadis" class="form-label">NIP Kepala Dinas</label>
                                <input type="text" name="nip_kadis" id="nip_kadis" class="form-control"
                                    value="{{ old('nip_kadis', $sertifikat->nip_kadis) }}" required>
                                @error('nip_kadis')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <label for="approve_kadis" class="form-label">Status Persetujuan Kepala Dinas</label>
                                <select name="approve_kadis" id="approve_kadis" class="form-select">
                                    <option value="1"
                                        {{ old('approve_kadis', $sertifikat->approve_kadis) == 1 ? 'selected' : '' }}>
                                        Disetujui
                                    </option>
                                    <option value="0"
                                        {{ old('approve_kadis', $sertifikat->approve_kadis) == 0 ? 'selected' : '' }}>
                                        Belum Disetujui
                                    </option>
                                </select>
                                @error('approve_kadis')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="sts_diambil" class="form-label">Status Sertifikat Diambil</label>
                                <select name="sts_diambil" id="sts_diambil" class="form-select">
                                    <option value="1"
                                        {{ old('sts_diambil', $sertifikat->sts_diambil) == 1 ? 'selected' : '' }}>
                                        Diambil
                                    </option>
                                    <option value="0"
                                        {{ old('sts_diambil', $sertifikat->sts_diambil) == 0 ? 'selected' : '' }}>
                                        Belum Diambil
                                    </option>
                                </select>
                                @error('sts_diambil')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" onclick="previousStep(3)">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function updateProgressBar(step) {
            const progressBar = document.getElementById('progress-bar');
            const stepTitles = ['Data Pribadi', 'Data Sertifikat', 'Data Pembimbing', 'Data Kepala Dinas'];
            const stepPercentage = (step / 4) * 100;
            progressBar.style.width = stepPercentage + '%';
            progressBar.setAttribute('aria-valuenow', stepPercentage);
            progressBar.innerHTML = `Langkah ${step} dari 4 (${stepTitles[step - 1]})`;
        }

        function nextStep(step) {
            document.querySelectorAll('.form-step').forEach((element) => element.style.display = 'none');
            document.getElementById('step' + step).style.display = 'block';
            updateProgressBar(step);
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function previousStep(step) {
            document.querySelectorAll('.form-step').forEach((element) => element.style.display = 'none');
            document.getElementById('step' + step).style.display = 'block';
            updateProgressBar(step);
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function saveStepData(step) {
            const elements = document.querySelectorAll(`#step${step} input, #step${step} select`);
            elements.forEach(el => {
                localStorage.setItem(el.name, el.value);
            });
        }

        function loadStepData() {
            const elements = document.querySelectorAll('input, select');
            elements.forEach(el => {
                if (localStorage.getItem(el.name)) {
                    el.value = localStorage.getItem(el.name);
                }
            });
        }
    </script>

    <style>
        /* Fonts */
        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        /* Header Dashboard */
        .dashboard-header {
            font-size: 1.8rem;
            font-weight: 600;
            color: #f8f9fa;
            margin-bottom: 1.5rem;
            text-align: center;
            position: relative;
        }

        .dashboard-header:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: #4361ee;
            border-radius: 3px;
        }

        /* Progress Bar */
        .progress {
            height: 10px;
            border-radius: 5px;
            background-color: #e9ecef;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .progress-bar {
            background-color: #4361ee;
            color: white;
            font-size: 0.8rem;
            font-weight: 500;
            line-height: 10px;
            text-align: center;
            transition: width 0.6s ease;
        }

        /* Card Styles */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .card-header {
            background-color: #4361ee;
            color: white;
            border-bottom: none;
            padding: 1rem 1.5rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .card-header h5 {
            font-size: 1.1rem;
            margin: 0;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .card-body {
            padding: 1.5rem;
            background-color: white;
        }

        /* Form Elements */
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 0.6rem 1rem;
            font-size: 0.95rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .btn-primary {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        .btn-primary:hover {
            background-color: #3a56d4;
            border-color: #3a56d4;
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            color: #6c757d;
            border-color: #6c757d;
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: white;
            transform: translateY(-1px);
        }

        .btn-success {
            background-color: #38b000;
            border-color: #38b000;
        }

        .btn-success:hover {
            background-color: #2d9200;
            border-color: #2d9200;
            transform: translateY(-1px);
        }

        /* Text Error */
        .text-danger {
            color: #dc3545;
            font-size: 0.8rem;
            font-weight: 500;
            margin-top: 0.25rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.25rem;
            }

            .dashboard-header {
                font-size: 1.5rem;
            }

            .btn {
                padding: 0.5rem 1.25rem;
                font-size: 0.9rem;
            }
        }
    </style>
@endsection