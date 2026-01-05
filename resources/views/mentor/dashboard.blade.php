@extends('layouts.app')

@section('title', 'Dashboard SIMGANG')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    {{-- Jika ada CSS khusus untuk modal pengumuman, tambahkan di sini --}}
    <style>
   /* Basic Modal Styles */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1000; /* Sit on top */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgba(0,0,0,0.5); /* Hitam transparan solid */
    /* backdrop-filter: blur(4px); /* Efek blur di belakang form */ */
    justify-content: center; /* Memposisikan konten modal di tengah horizontal */
    align-items: center; /* Memposisikan konten modal di tengah vertikal */
}

.modal.show {
    display: flex; /* Mengaktifkan display flex saat modal ditampilkan */
}

.modal-content {
    background-color: white; /* Menggunakan warna putih solid untuk latar belakang konten modal */
    margin: auto; /* Memposisikan konten modal di tengah */
    padding: 20px; /* Padding kembali ke nilai asli */
    border-radius: 8px; /* Border-radius kembali ke nilai asli */
    box-shadow: 0 4px 8px rgba(0,0,0,0.2); /* Box-shadow kembali ke nilai asli */
    width: 90%;
    max-width: 600px;
    position: relative;
    animation: modalSlide 0.3s ease; /* Animasi tetap dipertahankan */
}

/* Animasi baru untuk modal (dari sebelumnya) */
@keyframes modalSlide {
    from { opacity: 0; transform: translateY(-50px); }
    to { opacity: 1; transform: translateY(0); }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--border-color); /* Menggunakan variabel CSS */
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.modal-title {
    margin: 0;
    font-size: 1.5em;
    color: var(--text-color); /* Menggunakan variabel CSS */
}

.modal-header .close {
    background: none;
    border: none;
    font-size: 1.5em;
    cursor: pointer;
    color: var(--text-color); /* Menggunakan variabel CSS */
}

.form-group {
    margin-bottom: 15px;
}

.form-label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: var(--text-color); /* Menggunakan variabel CSS */
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border-color); /* Menggunakan variabel CSS */
    border-radius: 4px;
    background-color: var(--input-bg-color); /* Menggunakan variabel CSS */
    color: var(--text-color); /* Menggunakan variabel CSS */
    box-sizing: border-box;
}

.form-control.textarea {
    min-height: 100px;
    resize: vertical;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

/* Alert Styles */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    display: none; /* Hidden by default */
    align-items: center;
    gap: 10px;
}

.alert.show {
    display: flex;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border-color: #c3e6cb;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border-color: #f5c6cb;
}

/* General button styles (adjust based on your main CSS) */
.btn {
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: background-color 0.2s ease;
}

.btn-primary {
    background-color: var(--primary-color); /* Menggunakan variabel CSS */
    color: white;
    border: 1px solid var(--primary-color); /* Menggunakan variabel CSS */
}

.btn-primary:hover {
    background-color: var(--primary-dark); /* Menggunakan variabel CSS */
}

.btn-secondary {
    background-color: var(--secondary-color); /* Menggunakan variabel CSS */
    color: white;
    border: 1px solid var(--secondary-color); /* Menggunakan variabel CSS */
}

.btn-secondary:hover {
    background-color: var(--secondary-dark); /* Menggunakan variabel CSS */
}

.btn-warning {
    background-color: var(--warning-color); /* Menggunakan variabel CSS */
    color: white;
    border: 1px solid var(--warning-color); /* Menggunakan variabel CSS */
}

.btn-warning:hover {
    background-color: var(--warning-dark); /* Menggunakan variabel CSS */
}

.btn-danger {
    background-color: var(--danger-color); /* Menggunakan variabel CSS */
    color: white;
    border: 1px solid var(--danger-color); /* Menggunakan variabel CSS */
}

.btn-danger:hover {
    background-color: var(--danger-dark); /* Menggunakan variabel CSS */
}

.btn-sm {
    padding: 5px 10px;
    font-size: 0.8rem;
}

/* Announcements Specific Styles */
:root {
    --primary: #007bff;
    --success: #28a745;
    --danger: #dc3545;
    --warning: #ffc107;
    --info: #17a2b8;
    --light: #f8f9fa;
    --dark: #343a40;
    --secondary: #6c757d;
    /* Tambahkan variabel CSS yang hilang jika diperlukan oleh dashboard.css atau tema Anda */
    --card-bg-color: white;
    --border-color: #e0e0e0;
    --text-color: #333;
    --input-bg-color: white;
    --primary-color: #007bff;
    --primary-dark: #0056b3;
    --secondary-color: #6c757d;
    --secondary-dark: #5a6268;
    --warning-color: #ffc107;
    --warning-dark: #e0a800;
    --danger-color: #dc3545;
    --danger-dark: #c82333;
    --background-color: #f4f7f6; /* Contoh, sesuaikan jika ada di dashboard.css */
}

* >
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5f5f5;
        color: #333;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
    }

    .header h1 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .header p {
        opacity: 0.9;
    }

    .actions {
        display: flex;
        justify-content: between;
        margin-bottom: 2rem;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: #667eea;
        color: white;
        border: 1px solid #667eea;
    }

    .btn-primary:hover {
        background: #5a6fd8;
        transform: translateY(-2px);
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 12px;
    }

    .announcements-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2rem;
    }

    .announcement-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .announcement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .announcement-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #2d3748;
    }

    .announcement-type {
        display: inline-block;
        background: #667eea;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        margin-bottom: 1rem;
    }

    .announcement-content {
        color: #4a5568;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .announcement-date {
        color: #718096;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .announcement-actions {
        display: flex;
        gap: 10px;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #718096;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #cbd5e0;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: #4a5568;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 2rem;
        border-radius: 10px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .modal-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #000000;
    }

    .close {
        font-size: 1.5rem;
        cursor: pointer;
        color: #718096;
    }

    .close:hover {
        color: #2d3748;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #4a5568;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 2px solid #e2e8f0;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .alert {
        padding: 1rem;
        border-radius: 6px;
        margin-bottom: 1rem;
        display: none;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    @media (max-width: 768px) {
        .container {
            padding: 10px;
        }

        .announcements-grid {
            grid-template-columns: 1fr;
        }

        .modal-content {
            width: 95%;
            margin: 10% auto;
        }
    }

</style>
@endsection

@section('content')
<main>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="dashboard-title">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard SIMGANG
            </div>
            <div class="dashboard-actions">
                <button class="action-button btn-secondary">
                    <i class="fas fa-download"></i> Ekspor Data
                </button>
                <a href="{{ route('mentor.create') }}" class="action-button btn-primary">
                    <i class="fas fa-user-plus"></i> Tambah Siswa
                </a>

                <a href="{{ route('mentor.pending') }}" class="action-button btn-warning">
        <i class="fas fa-user-clock"></i> Siswa Menunggu Persetujuan
    </a>
            </div>
        </div>

        <div class="dashboard-welcome">
            <div class="welcome-text">
                <h2>Selamat Datang, Admin!</h2>
                <p>Pantau dan kelola proses magang dengan mudah. Berikut adalah ringkasan data magang terkini Dinas Komunikasi dan Informatika Kabupaten Cilacap.</p>
            </div>
            <div class="welcome-date">
                <div>Hari ini</div>
                <div class="date" id="current-date"></div>
            </div>
        </div>

        <div class="stat-cards">
            {{-- Kartu Siswa Aktif --}}
            <div class="stat-card" style="border-left-color: var(--info);">
                <div class="stat-header">
                    <div class="stat-icon" style="background-color: var(--info);">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $siswaAktif }}</div>
                <div class="stat-label">Siswa Aktif</div>
                <div class="stat-footer">
                    <a href="{{ route('dashboard.siswaaktif') }}" class="stat-link">
                        <span>Lihat detail</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Kartu Menunggu Magang --}}
            <div class="stat-card" style="border-left-color: var(--warning);">
                <div class="stat-header">
                    <div class="stat-icon" style="background-color: var(--warning);">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $menungguMagang }}</div>
                <div class="stat-label">Menunggu Magang</div>
                <div class="stat-footer">
                    <a href="{{ route('dashboard.menunggumagang') }}" class="stat-link">
                        <span>Lihat detail</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Kartu Sekolah --}}
            <div class="stat-card" style="border-left-color: var(--secondary);">
                <div class="stat-header">
                    <div class="stat-icon" style="background-color: var(--secondary);">
                        <i class="fas fa-school"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $sekolahCount }}</div>
                <div class="stat-label">Sekolah</div>
                <div class="stat-footer">
                    <a href="{{ route('dashboard.sekolah') }}" class="stat-link">
                        <span>Lihat detail</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Kartu Siswa Lulus --}}
            <div class="stat-card" style="border-left-color: var(--success);">
                <div class="stat-header">
                    <div class="stat-icon" style="background-color: var(--success);">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $siswaLulus }}</div>
                <div class="stat-label">Siswa Lulus</div>
                <div class="stat-footer">
                    <a href="{{ route('dashboard.siswalulus') }}" class="stat-link">
                        <span>Lihat detail</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="side-by-side">
            <div class="dashboard-content">
                <div class="content-header">
                    <div class="content-title">
                        <div class="icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        Data Statistik Bidang
                    </div>
                    <div class="content-action">
                        <a href="{{ route('dashboard.statistik.magang') }}" class="content-action-link">
                            <span>Laporan Lengkap</span>
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
                <div class="chart-container">
                    <div class="chart-wrapper">
                        <canvas id="bidangChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-content">
                <div class="content-header">
                    <div class="content-title">
                        <div class="icon me-2">
                            <i class="fas fa-users"></i>
                        </div>
                        Daftar Anak Magang Aktif
                    </div>
                    <div class="current-datetime text-muted" id="currentDatetime"></div>
                </div>
                <div class="internship-students-list-container">
                    <div class="mb-4">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchInternshipStudentInput" placeholder="Cari siswa aktif (nama, sekolah, jurusan, NIM/NIS)...">
                            <button class="btn btn-primary" type="button" id="searchInternshipStudentBtn">
                                <i class="fas fa-search me-1"></i> Cari
                            </button>
                        </div>
                    </div>
                    <div id="internshipLoading" class="empty-inbox text-center py-4" style="display: none;">
                        <i class="fas fa-spinner fa-spin fa-3x text-primary mb-3"></i>
                        <h4 class="text-gray-700">Memuat daftar siswa...</h4>
                        <p class="text-gray-500">Harap tunggu sebentar.</p>
                    </div>
                    <div id="noInternshipStudentsFound" class="empty-inbox text-center py-4" style="display: none;">
                        <i class="fas fa-frown fa-3x text-warning mb-3"></i>
                        <h4 class="text-gray-700">Tidak ada siswa magang ditemukan.</h4>
                        <p class="text-gray-500" id="noStudentsMessage"></p>
                    </div>
                    <ul class="list-group list-group-flush" id="internshipStudentsList"></ul>
                </div>
            </div>
        </div>
        
        <div class="dashboard-content mt-4">
            <div class="content-header">
                <div class="content-title">
                    <div class="icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    Pengumuman
                </div>
                <div class="content-action">
                    <a href="#" class="content-action-link" onclick="openModal('create')">
                        <span>Tambah Pengumuman</span>
                        <i class="fas fa-plus"></i>
                    </a>
                </div>
            </div>
            <div class="announcements-grid" id="announcementsGrid">
                </div>
        </div>

    </div>
</main>
    
<div class="modal fade" id="assignTaskModal" tabindex="-1" aria-labelledby="assignTaskModalLabel" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="assignTaskModalLabel"><i class="fas fa-tasks me-2"></i> Tetapkan Tugas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" role="alert">
                    Menetapkan tugas untuk siswa: <strong id="taskRecipientName"></strong>
                </div>
                <form id="assignTaskForm">
                    <input type="hidden" id="taskStudentSertifikatId">
                    <div class="mb-3">
                        <label for="taskTitle" class="form-label">Judul Tugas</label>
                        <input type="text" class="form-control" id="taskTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="taskDescription" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="taskDescription" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="taskDueDate" class="form-label">Tenggat Waktu</label>
                        <input type="date" class="form-control" id="taskDueDate">
                    </div>
                    <div id="assignTaskAlert" class="alert mt-3" style="display:none;"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="submitAssignTaskBtn">Tetapkan Tugas</button>
            </div>
        </div>
    </div>
</div>

<div id="announcementModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle" class="modal-title">Tambah Pengumuman</h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="announcementForm">
            <div class="form-group">
                <label class="form-label" for="title">Judul Pengumuman</label>
                <input type="text" id="title" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="type">Jenis Pengumuman</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="">Pilih Jenis</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Beasiswa">Beasiswa</option>
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Informasi">Informasi</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="content">Isi Pengumuman</label>
                <textarea id="content" name="content" class="form-control" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="published_at">Tanggal Publikasi</label>
                <input type="date" id="published_at" name="published_at" class="form-control">
            </div>
            <div class="form-group">
                <button type="submit" id="submitBtn" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button type="button" class="btn btn-danger" onclick="closeModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Konfirmasi Hapus</h2>
            <span class="close" onclick="closeDeleteModal()">&times;</span>
        </div>
        <p>Apakah Anda yakin ingin menghapus pengumuman "<span id="deleteItemTitle"></span>"?</p>
        <div class="form-group">
            <button id="confirmDeleteBtn" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
            <button type="button" class="btn btn-primary" onclick="closeDeleteModal()">
                <i class="fas fa-times"></i> Batal
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    {{-- Script untuk Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set tanggal hari ini dengan format lokal Indonesia
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const today = new Date();
            document.getElementById('current-date').textContent = today.toLocaleDateString('id-ID', options);

            // Data untuk Chart.js dari PHP
            const chartLabels = JSON.parse('{!! $data->pluck("bidang") !!}');
            const chartValues = JSON.parse('{!! $data->pluck("total") !!}');

            // Konfigurasi chart
            const chartData = {
                labels: chartLabels,
                datasets: [{
                    label: 'Jumlah Siswa per Bidang',
                    data: chartValues,
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(255, 159, 64)',
                        'rgb(255, 205, 86)',
                        'rgb(75, 192, 192)',
                        'rgb(54, 162, 235)'
                    ],
                    borderColor: [
                        'rgb(255, 99, 132)',
                        'rgb(255, 159, 64)',
                        'rgb(255, 205, 86)',
                        'rgb(75, 192, 192)',
                        'rgb(54, 162, 235)'
                    ],
                    borderWidth: 1,
                }]
            };

            // Konfigurasi chart
            const config = {
                type: 'pie',
                data: chartData,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'Statistik Jumlah Siswa per Bidang Magang'
                        }
                    }
                },
            };

            // Buat chart
            const ctx = document.getElementById('bidangChart').getContext('2d');
            new Chart(ctx, config);
        });

         // Data storage
// Data storage
let announcements = [];
        let editingId = null;
        let deletingId = null;

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadAnnouncements();
        });

        // Modal functions
        function openModal(mode, id = null) {
            const modal = document.getElementById('announcementModal');
            const modalTitle = document.getElementById('modalTitle');
            const form = document.getElementById('announcementForm');
            const submitBtn = document.getElementById('submitBtn');

            if (mode === 'create') {
                modalTitle.textContent = 'Tambah Pengumuman';
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Simpan';
                form.reset();
                editingId = null;
            } else if (mode === 'edit' && id) {
                modalTitle.textContent = 'Edit Pengumuman';
                submitBtn.innerHTML = '<i class="fas fa-edit"></i> Update';
                editingId = id;
                
                const announcement = announcements.find(a => a.id === id);
                if (announcement) {
                    document.getElementById('title').value = announcement.title;
                    document.getElementById('type').value = announcement.type;
                    document.getElementById('content').value = announcement.content;
                    document.getElementById('published_at').value = announcement.published_at || announcement.formatted_published_at;
                }
            }

            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('announcementModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            editingId = null;
        }

        function openDeleteModal(id) {
            const modal = document.getElementById('deleteModal');
            const deleteItemTitle = document.getElementById('deleteItemTitle');
            
            const announcement = announcements.find(a => a.id === id);
            if (announcement) {
                deleteItemTitle.textContent = announcement.title;
                deletingId = id;
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            deletingId = null;
        }

        // Form submission
        document.getElementById('announcementForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const announcementData = {
                title: formData.get('title'),
                type: formData.get('type'),
                content: formData.get('content'),
                published_at: formData.get('published_at'),
            };

            if (editingId) {
                // Update existing announcement
                updateAnnouncement(editingId, announcementData);
            } else {
                // Add new announcement
                createAnnouncement(announcementData);
            }
        });

        // Create new announcement
        function createAnnouncement(data) {
            const url = "{{ route('notifikasi') }}";
            
            $.ajax({
                url: url,
                type: "POST",
                data: JSON.stringify(data),
                contentType: "application/json", 
                dataType: "json", 
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        showAlert('success', 'Pengumuman berhasil ditambahkan!');
                        loadAnnouncements(); // Reload data from database
                        closeModal();
                    } else {
                        showAlert('error', 'Gagal menambahkan pengumuman!');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    showAlert('error', 'Terjadi kesalahan saat menambahkan pengumuman!');
                }
            });
        }

        // Update existing announcement
        function updateAnnouncement(id, data) {
            const url = `/dashboard/pengumuman/update/${id}`;
            
            $.ajax({
                url: url,
                type: "PUT",
                data: JSON.stringify(data),
                contentType: "application/json", 
                dataType: "json", 
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        showAlert('success', 'Pengumuman berhasil diperbarui!');
                        loadAnnouncements(); // Reload data from database
                        closeModal();
                    } else {
                        showAlert('error', 'Gagal memperbarui pengumuman!');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    showAlert('error', 'Terjadi kesalahan saat memperbarui pengumuman!');
                }
            });
        }

        // Delete confirmation
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (deletingId) {
                deleteAnnouncement(deletingId);
            }
        });

        // Delete announcement
        function deleteAnnouncement(id) {
            const url = `/dashboard/pengumuman/delete/${id}`;
            
            $.ajax({
                url: url,
                type: "DELETE",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        showAlert('success', 'Pengumuman berhasil dihapus!');
                        loadAnnouncements(); // Reload data from database
                        closeDeleteModal();
                    } else {
                        showAlert('error', 'Gagal menghapus pengumuman!');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    showAlert('error', 'Terjadi kesalahan saat menghapus pengumuman!');
                }
            });
        }

        // Load announcements from database
        function loadAnnouncements() {
            const url = "{{ route('announcements.get') }}";
            
            $.ajax({
                url: url,
                type: "GET",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        announcements = response.data;
                        renderAnnouncements();
                    } else {
                        console.error('Failed to load announcements:', response.message);
                        showAlert('error', 'Gagal memuat pengumuman!');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading announcements:', error);
                    // Fallback to sample data if database fails
                    loadSampleData();
                }
            });
        }

        // Fallback sample data
        function loadSampleData() {
            announcements = [
                {
                    id: 1,
                    title: 'Libur Semester Ganjil 2024',
                    type: 'Akademik',
                    content: 'Libur semester ganjil akan dimulai pada tanggal 15 Januari 2024 sampai dengan 30 Januari 2024.',
                    published_at: '2024-01-10',
                    created_at: '2024-01-08T10:00:00Z'
                },
                {
                    id: 2,
                    title: 'Pendaftaran Beasiswa Prestasi',
                    type: 'Beasiswa',
                    content: 'Pendaftaran beasiswa prestasi untuk semester genap tahun 2024 telah dibuka. Silakan mendaftar melalui portal akademik.',
                    published_at: '2024-01-12',
                    created_at: '2024-01-08T14:30:00Z'
                },
                {
                    id: 3,
                    title: 'Pelatihan Soft Skills',
                    type: 'Kegiatan',
                    content: 'Akan diadakan pelatihan soft skills untuk mahasiswa semester 6 dan 8. Daftar segera karena kuota terbatas.',
                    published_at: '2024-01-15',
                    created_at: '2024-01-08T16:45:00Z'
                }
            ];
            renderAnnouncements();
        }

        function renderAnnouncements() {
            const grid = document.getElementById('announcementsGrid');
            
            if (announcements.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-bullhorn"></i>
                        <h3>Belum ada pengumuman</h3>
                        <p>Klik tombol "Tambah Pengumuman" untuk membuat pengumuman baru</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = announcements.map(announcement => `
                <div class="announcement-card">
                    <div class="announcement-title">${announcement.title}</div>
                    <div class="announcement-type">${announcement.type}</div>
                    <div class="announcement-content">${announcement.content}</div>
                    <div class="announcement-date">
                        <i class="fas fa-calendar"></i> ${formatDate(announcement.published_at || announcement.formatted_published_at)}
                    </div>
                    <div class="announcement-actions">
                        <button class="btn btn-primary btn-sm" onclick="openModal('edit', ${announcement.id})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="openDeleteModal(${announcement.id})">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function formatDate(dateString) {
            if (!dateString) return 'Tanggal tidak valid';
            
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }

        function showAlert(type, message) {
            const alertElement = document.getElementById(type === 'success' ? 'alertSuccess' : 'alertError');
            const messageElement = document.getElementById(type === 'success' ? 'successMessage' : 'errorMessage');
            
            if (alertElement && messageElement) {
                messageElement.textContent = message;
                alertElement.style.display = 'block';
                
                setTimeout(() => {
                    alertElement.style.display = 'none';
                }, 3000);
            }
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            const announcementModal = document.getElementById('announcementModal');
            const deleteModal = document.getElementById('deleteModal');
            
            if (e.target === announcementModal) {
                closeModal();
            }
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });
        //siswa
        // Pastikan jQuery dan Bootstrap sudah dimuat sebelum skrip ini
     // Skrip JavaScript yang diperbarui agar sesuai dengan struktur HTML Bootstrap
     $(document).ready(function() {
            // Definisi elemen-elemen DOM
            const internshipLoading = $('#internshipLoading');
            const noInternshipStudentsFound = $('#noInternshipStudentsFound');
            const noStudentsMessage = $('#noStudentsMessage');
            const internshipStudentsList = $('#internshipStudentsList');
            const searchInternshipStudentInput = $('#searchInternshipStudentInput');
            const searchInternshipStudentBtn = $('#searchInternshipStudentBtn');
            const currentDatetimeElement = $('#currentDatetime');

            // Definisi elemen-elemen DOM untuk modal penetapan tugas
            const assignTaskModal = $('#assignTaskModal');
            const taskRecipientName = $('#taskRecipientName');
            const taskStudentSertifikatId = $('#taskStudentSertifikatId');
            const taskTitle = $('#taskTitle');
            const taskDescription = $('#taskDescription');
            const taskDueDate = $('#taskDueDate');
            const taskStatus = $('#taskStatus');
            const submitAssignTaskBtn = $('#submitAssignTaskBtn');
            const assignTaskAlert = $('#assignTaskAlert');

            // Fungsi untuk menampilkan tanggal dan waktu saat ini
            function updateCurrentDatetime() {
                const now = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                const formattedDatetime = now.toLocaleDateString('id-ID', options);
                currentDatetimeElement.text(formattedDatetime);
            }

            // Panggil fungsi untuk memperbarui tanggal dan waktu setiap detik
            updateCurrentDatetime();
            setInterval(updateCurrentDatetime, 1000);

            // Fungsi untuk mengambil dan menampilkan siswa magang berdasarkan tanggal dan kata kunci
            function fetchActiveInternshipStudents(date, searchTerm = '') {
                // Atur ulang tampilan secara agresif di awal setiap fetch
                internshipLoading.show();
                internshipStudentsList.empty();
                noInternshipStudentsFound.hide();

                // Bangun URL API dengan parameter 'date' dan 'search'
                const apiUrl = `/api/internship-students?date=${date}&search=${encodeURIComponent(searchTerm)}`;

                $.ajax({
                    url: apiUrl,
                    method: 'GET',
                    dataType: 'json',
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    },
                    success: function(response) {
                        internshipLoading.hide(); // Sembunyikan indikator loading
                        console.log('API response for active internship students:', response);

                        if (response.success && response.data.length > 0) {
                            internshipStudentsList.show();
                            noInternshipStudentsFound.hide();

                            response.data.forEach(student => {
                                const statusBadgeClass = student.status_magang === 'Sedang Berjalan' ? 'bg-success' : 'bg-secondary';
                                
                                const listItem = `
                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">${student.nama_lengkap} (${student.nim_nis})</h6>
                                            <p class="mb-1 text-muted">Asal Sekolah: ${student.asal_sekolah || '-'}</p>
                                            <p class="mb-1 text-muted">Jurusan: ${student.jurusan || '-'}</p>
                                            <p class="mb-1 text-muted">Bidang: ${student.bidang || '-'}</p>
                                            <small class="text-muted">Periode: ${new Date(student.tgl_mulai).toLocaleDateString('id-ID')} - ${new Date(student.tgl_selesai).toLocaleDateString('id-ID')}</small><br>
                                            <span class="badge ${statusBadgeClass}">${student.status_magang}</span>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <button type="button" class="btn btn-sm btn-info"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#assignTaskModal"
                                                    data-id-sertifikat="${student.id_sertifikat}"
                                                    data-nama-lengkap="${student.nama_lengkap}">
                                                <i class="fas fa-tasks me-1"></i> Tugas
                                            </button>
                                        </div>
                                    </li>
                                `;
                                internshipStudentsList.append(listItem);
                            });
                        } else {
                            internshipStudentsList.hide();
                            noInternshipStudentsFound.show();
                            noStudentsMessage.text(response.message || 'Tidak ada siswa magang aktif ditemukan.');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        internshipLoading.hide();
                        internshipStudentsList.hide();
                        noInternshipStudentsFound.show();
                        let errorMessage = 'Gagal memuat daftar siswa. Terjadi kesalahan jaringan atau server.';
                        if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                            errorMessage = jqXHR.responseJSON.message;
                        } else if (jqXHR.status === 422) {
                            const errors = jqXHR.responseJSON.errors;
                            errorMessage = 'Validasi Gagal: ';
                            for (const key in errors) {
                                errorMessage += errors[key][0] + ' ';
                            }
                        }
                        noStudentsMessage.text(errorMessage);
                        console.error('Error fetching active internship students:', textStatus, errorThrown, jqXHR.responseText, jqXHR);
                    }
                });
            }

            // Panggil fungsi untuk memuat daftar siswa aktif saat halaman pertama kali dimuat, menggunakan tanggal hari ini
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            const formattedDate = `${year}-${month}-${day}`;
            fetchActiveInternshipStudents(formattedDate);

            // Event listener untuk tombol pencarian
            searchInternshipStudentBtn.on('click', function() {
                const searchTerm = searchInternshipStudentInput.val();
                // Gunakan tanggal hari ini saat melakukan pencarian
                fetchActiveInternshipStudents(formattedDate, searchTerm);
            });

            // Event listener untuk input pencarian saat 'Enter' ditekan
            searchInternshipStudentInput.on('keypress', function(e) {
                if (e.which === 13) {
                    searchInternshipStudentBtn.click();
                }
            });

            // --- Event listener untuk modal 'assignTaskModal' ---
            assignTaskModal.on('show.bs.modal', function (event) {
                const button = $(event.relatedTarget);
                const studentIdSertifikat = button.data('id-sertifikat');
                const studentNamaLengkap = button.data('nama-lengkap');

                taskRecipientName.text(studentNamaLengkap);
                taskStudentSertifikatId.val(studentIdSertifikat);

                taskTitle.val('');
                taskDescription.val('');
                taskDueDate.val('');
                taskStatus.val('pending');
                assignTaskAlert.hide().removeClass('alert-success alert-danger alert-info');
                submitAssignTaskBtn.prop('disabled', false);
            });

            // --- Event listener untuk tombol 'Tetapkan Tugas' di modal assignTaskModal ---
            submitAssignTaskBtn.on('click', function() {
                const sertifikatPklId = taskStudentSertifikatId.val();
                const title = taskTitle.val();
                const description = taskDescription.val();
                const dueDate = taskDueDate.val();
                const status = taskStatus.val();

                if (!title.trim()) {
                    assignTaskAlert.text('Judul tugas tidak boleh kosong.').removeClass('alert-success alert-info').addClass('alert-danger').show();
                    return;
                }

                assignTaskAlert.text('Menetapkan tugas...').removeClass('alert-danger alert-success').addClass('alert-info').show();
                submitAssignTaskBtn.prop('disabled', true);

                $.ajax({
                    url: '/api/tasks/assign',
                    method: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: {
                        sertifikat_pkl_id: sertifikatPklId,
                        title: title,
                        description: description,
                        due_date: dueDate,
                        status: status
                    },
                    success: function(response) {
                        if (response.success) {
                            assignTaskAlert.text(response.message).removeClass('alert-info alert-danger').addClass('alert-success').show();
                        } else {
                            assignTaskAlert.text('Gagal menetapkan tugas: ' + (response.message || 'Terjadi kesalahan.')).removeClass('alert-info alert-success').addClass('alert-danger').show();
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        let errorMessage = 'Gagal menetapkan tugas. Terjadi kesalahan jaringan atau server.';
                        if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                            errorMessage = jqXHR.responseJSON.message;
                        } else if (jqXHR.status === 422) {
                            const errors = jqXHR.responseJSON.errors;
                            errorMessage = 'Validasi Gagal: ';
                            for (const key in errors) {
                                errorMessage += errors[key][0] + ' ';
                            }
                        }
                        assignTaskAlert.text(errorMessage).removeClass('alert-info alert-success').addClass('alert-danger').show();
                        console.error('Error assigning task:', textStatus, errorThrown, jqXHR.responseText, jqXHR);
                    },
                    complete: function() {
                        submitAssignTaskBtn.prop('disabled', false);
                    }
                });
            });
        });
                  
</script>
@endsection