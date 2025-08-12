@extends('layouts.app')

@section('title', 'Dashboard Siswa SIMGANG')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Di bagian <head> untuk CSS, atau di bagian bawah <body> untuk JS -->
<!-- Bootstrap CSS (jika belum ada) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome CSS (jika belum ada) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<!-- Bootstrap JS Bundle (HARUS ADA dan dimuat setelah CSS) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
    
    /* Tambahan CSS untuk tampilan pengumuman */
    .announcements-section {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        margin-top: 2rem;
    }

    .announcements-section .section-header {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .announcements-section .section-header i {
        color: #4f46e5; /* Warna ikon sesuai tema */
    }

    /* Styling untuk grid pengumuman */
    .announcements-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Sesuaikan lebar kolom */
        gap: 1.5rem; /* Jarak antar kartu pengumuman */
    }

    .announcement-card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        transition: all 0.2s ease-in-out;
    }

    .announcement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    }

    .announcement-card .card-title {
        font-weight: 700;
        font-size: 1.25rem;
        color: #1f2937;
        margin-bottom: 0.75rem;
    }

    .announcement-card .badge {
        display: inline-block;
        padding: 0.3em 0.6em;
        font-size: 0.75em;
        font-weight: 600;
        line-height: 1;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.375rem;
        margin-bottom: 0.75rem;
        background-color: #6c757d; /* Default secondary */
    }

    .announcement-card .card-content {
        font-size: 0.95rem;
        color: #374151;
        line-height: 1.5;
        margin-bottom: 1rem;
        flex-grow: 1; /* Memastikan konten mengisi ruang yang tersedia */
    }

    .announcement-card .card-date {
        font-size: 0.85rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: auto; /* Mendorong tanggal ke bawah */
    }

    .empty-state {
        text-align: center;
        padding: 3rem 0;
        color: #94a3b8;
    }

    .empty-state i {
        color: #cbd5e1;
        margin-bottom: 1rem;
        font-size: 4rem;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 1rem;
    }

    /* Styling untuk modal pengumuman */
    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 1.5rem;
        background-color: #f9fafb;
        border-radius: 12px 12px 0 0;
    }

    .modal-title {
        font-weight: 600;
        color: #1f2937;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 1rem 1.5rem;
        background-color: #f9fafb;
        border-radius: 0 0 12px 12px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .announcements-grid {
            grid-template-columns: 1fr; /* Satu kolom di layar kecil */
        }
    }
    /*data*/
    /* Statistics Section */
.chart-container {
    padding: 25px;
}

.monthly-summary {
    margin-bottom: 30px;
}

.summary-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.summary-header h3 {
    margin: 0;
    color: #2c3e50;
    font-size: 18px;
}

.month-selector {
    display: flex;
    align-items: center;
    gap: 15px;
}

.month-btn {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
}

.month-btn:hover {
    background: #e9ecef;
}

#currentMonth {
    font-weight: 600;
    color: #2c3e50;
    min-width: 120px;
    text-align: center;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.summary-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    border-left: 4px solid;
}

.summary-total { border-left-color: #6c757d; }
.summary-present { border-left-color: #28a745; }
.summary-absent { border-left-color: #dc3545; }
.summary-permission { border-left-color: #ffc107; }

.summary-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    color: white;
}

.summary-total .summary-icon { background: #6c757d; }
.summary-present .summary-icon { background: #28a745; }
.summary-absent .summary-icon { background: #dc3545; }
.summary-permission .summary-icon { background: #ffc107; }

.summary-number {
    font-size: 24px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 5px;
}

.summary-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.summary-percentage {
    font-size: 14px;
    font-weight: 600;
    margin-top: 5px;
}

.summary-present .summary-percentage { color: #28a745; }
.summary-absent .summary-percentage { color: #dc3545; }
.summary-permission .summary-percentage { color: #ffc107; }

.chart-wrapper {
    height: 300px;
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Attendance Section */
.attendance-container {
    padding: 25px;
}

.current-time {
    text-align: center;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    margin-bottom: 25px;
    font-size: 18px;
    font-weight: 600;
}

.attendance-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.stat-hadir { border-left: 4px solid #28a745; }
.stat-alpha { border-left: 4px solid #dc3545; }
.stat-izin { border-left: 4px solid #ffc107; }

.stat-number {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 5px;
}

.stat-hadir .stat-number { color: #28a745; }
.stat-alpha .stat-number { color: #dc3545; }
.stat-izin .stat-number { color: #ffc107; }

.stat-label {
    font-size: 14px;
    color: #6c757d;
    font-weight: 500;
}

.attendance-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
}

.attendance-date {
    font-weight: 600;
    color: #2c3e50;
}

.status-badge {
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    background: #6c757d;
    color: white;
    display: flex;
    align-items: center;
    gap: 5px;
}

.attendance-form {
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s;
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
}

.btn-group {
    display: flex;
    gap: 15px;
}

.btn {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s;
}

.btn-primary {
    background: #28a745;
    color: white;
}

.btn-primary:hover {
    background: #218838;
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
}

.attendance-history {
    border-top: 1px solid #e9ecef;
    padding-top: 25px;
}

.history-title {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.history-list {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    min-height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-style: italic;
}

/* Announcements Section */
.announcements-section {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    padding: 25px;
    margin-top: 30px;
}

.section-header {
    color: #2c3e50;
    margin-bottom: 25px;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #6c757d;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

.announcements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.announcement-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    border-left: 4px solid #667eea;
}

.announcement-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.card-title {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
}

.badge {
    font-size: 11px;
    padding: 4px 10px;
    border-radius: 15px;
    background: #667eea;
    color: white;
    margin-bottom: 10px;
    display: inline-block;
}

.card-content {
    color: #6c757d;
    line-height: 1.5;
    margin-bottom: 15px;
}

.card-date {
    font-size: 12px;
    color: #adb5bd;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Tambahan CSS untuk tampilan pengumuman */
.announcements-section {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    padding: 1.5rem;
    margin-top: 2rem;
}

.announcements-section .section-header {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.announcements-section .section-header i {
    color: #4f46e5; /* Warna ikon sesuai tema */
}

 /* Styling Umum untuk Dashboard */
 body 
        .content-title .icon { margin-right: 10px; color: #007bff; }
        .content-action .content-action-link { text-decoration: none; background-color: #007bff; color: white; padding: 8px 15px; border-radius: 5px; font-size: 0.9em; display: flex; align-items: center; transition: background-color 0.3s ease; }
        .content-action .content-action-link:hover { background-color: #0056b3; }
        .content-action .content-action-link span { margin-right: 5px; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .modal-header h2 { margin: 0; font-size: 1.5em; }
        .close-button { color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer; line-height: 1; }
        .close-button:hover, .close-button:focus { color: black; text-decoration: none; cursor: pointer; }
        .attendance-list table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .attendance-list th, .attendance-list td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .attendance-list th { background-color: #f2f2f2; font-weight: bold; color: #555; }
        .attendance-list tr:nth-child(even) { background-color: #f9f9f9; }
        .attendance-list tr:hover { background-color: #f1f1f1; }
        .content-action-link 
{
    display: inline-flex; /* Memungkinkan item di dalamnya diatur dengan flexbox */
    align-items: center;  /* Mengatur vertikal tengah */
    justify-content: center; /* Mengatur horizontal tengah */
    padding: 8px 15px; /* <--- SESUAIKAN PADDING UNTUK UKURAN LEBIH KECIL */
    font-size: 0.9em;  /* <--- SESUAIKAN UKURAN FONT */
    background-color: #007bff; /* Warna biru */
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
    cursor: pointer;
    gap: 8px; /* Jarak antara teks dan ikon */
    height: 35px; /* <--- TAMBAHKAN HEIGHT JIKA PERLU KONTROL LEBIH BAIK */
}

.content-action-link:hover {
    background-color: #0056b3; /* Warna biru lebih gelap saat hover */
}

/* Jika Anda memiliki ikon di dalam tombol, pastikan ukurannya juga sesuai */
.content-action-link .fas {
    font-size: 0.8em; /* Ukuran ikon, bisa disesuaikan */
}

/* Optional: jika Anda ingin tombolnya hanya selebar isinya (bukan full width) */
.content-action {
    /* Jika .content-action adalah parent dari tombol, pastikan tidak ada width: 100% atau display: block yang berlebihan */
    display: flex; /* Atau block, sesuai layout Anda */
    justify-content: flex-end; /* Posisikan tombol ke kanan jika diinginkan */
    margin-top: 15px; /* Jarak dari elemen di atasnya */
}
/* ========================================================= */
/* --- CSS Khusus untuk Riwayat 5 Hari Terakhir (Dashboard Utama) --- */
/* ========================================================= */

.recent-attendance-section {
    background-color: #f9fbfe; /* Latar belakang sangat terang */
    border: 1px solid #e0e6ed; /* Border tipis */
    padding: 25px; /* Padding di sekitar konten */
    border-radius: 10px; /* Sudut membulat */
    box-shadow: 0 2px 8px rgba(0,0,0,0.05); /* Sedikit bayangan */
    margin-bottom: 25px; /* Jarak dari elemen bawahnya */
}

.recent-attendance-section h3 {
    margin-top: 0; /* Hapus margin atas default */
    color: #333; /* Warna teks gelap */
    font-size: 1.4em; /* Ukuran font judul */
    display: flex; /* Gunakan flexbox untuk ikon dan teks */
    align-items: center; /* Sejajarkan vertikal ikon dan teks */
    gap: 10px; /* Jarak antara ikon dan teks */
    padding-bottom: 12px; /* Padding bawah judul */
    margin-bottom: 20px; /* Jarak dari daftar riwayat */
    border-bottom: 1px solid #e9ecef; /* Garis bawah judul */
}

.recent-attendance-section h3 .fas {
    color: #6a11cb; /* Warna ikon riwayat */
    font-size: 1.1em; /* Ukuran ikon sedikit lebih besar dari teks */
}

/* Kontainer untuk daftar item riwayat */
#recentAttendanceList {
    display: flex; /* Gunakan flexbox untuk daftar */
    flex-direction: column; /* Tata letak item secara vertikal */
    gap: 12px; /* Jarak antar setiap item riwayat */
}

/* Gaya untuk setiap item riwayat individual */
.recent-attendance-item {
    display: grid; /* Gunakan Grid untuk tata letak kolom yang responsif */
    grid-template-columns: 2.5fr 1.2fr 2fr 1fr; /* Definisi kolom: Tanggal | Status | Keterangan | Waktu */
    align-items: center; /* Sejajarkan item di tengah secara vertikal */
    gap: 15px; /* Jarak antar kolom */
    padding: 12px 15px; /* Padding di dalam setiap item */
    border-bottom: 1px dashed #e0e0e0; /* Garis putus-putus antar item */
    font-size: 0.95em; /* Ukuran font item */
    background-color: #ffffff; /* Latar belakang item */
    border-radius: 8px; /* Sudut membulat item */
    transition: background-color 0.2s ease, transform 0.1s ease; /* Efek transisi saat hover */
}

.recent-attendance-item:last-child {
    border-bottom: none; /* Hapus border bawah untuk item terakhir */
}

.recent-attendance-item:hover {
    background-color: #f5f5f5; /* Warna latar saat hover */
    transform: translateY(-1px); /* Sedikit efek naik saat hover */
}

/* Gaya untuk masing-masing bagian dalam item riwayat */
.recent-item-date {
    font-weight: 600; /* Tebal untuk tanggal */
    color: #34495e; /* Warna teks tanggal */
}

.recent-item-status {
    text-align: center; /* Pusatkan teks status */
    font-weight: 700; /* Sangat tebal untuk status */
    display: flex;
    align-items: center;
    justify-content: center; /* Pusatkan ikon dan teks */
    gap: 5px; /* Jarak antara ikon dan teks status */
}

.recent-item-status .fas {
    font-size: 0.9em; /* Ukuran ikon status */
}

/* Warna untuk status badge di riwayat singkat */
.status-hadir { color: #28a745; } /* Hijau */
.status-izin { color: #ffc107; } /* Kuning */
.status-alpha { color: #dc3545; } /* Merah */
@media (max-width: 768px) {
    .recent-attendance-section {
        padding: 20px; /* Kurangi padding di layar kecil */
    }
    .recent-attendance-section h3 {
        font-size: 1.2em; /* Ukuran judul lebih kecil */
        flex-direction: column; /* Tumpuk ikon dan teks judul */
        align-items: flex-start; /* Sejajarkan ke kiri */
    }
    .recent-attendance-item {
        grid-template-columns: 1fr; /* Tumpuk semua elemen secara vertikal */
        row-gap: 8px; /* Jarak antar baris saat ditumpuk */
        padding: 12px; /* Sesuaikan padding */
    }
    .recent-item-date,
    .recent-item-status,
    .recent-item-keterangan,
    .recent-item-time {
        grid-column: span 1; /* Pastikan mengambil satu kolom penuh */
        text-align: left !important; /* Semua teks sejajar kiri */
    }
    .recent-item-status {
        justify-content: flex-start; /* Sejajarkan status ke kiri */
    }
}

@media (max-width: 480px) {
    .recent-attendance-section {
        padding: 15px; /* Padding lebih kecil lagi */
    }
    .recent-attendance-item {
        font-size: 0.85em; /* Ukuran font lebih kecil */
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
        </div>
        
        <div class="dashboard-welcome">
            <div class="welcome-text">
                <h2>Selamat Datang, Siswa!</h2>
                <p>Pantau dan kelola proses magang dengan mudah. Berikut adalah ringkasan data magang terkini Dinas Komuninikasi dan Informatika Kabupaten Cilacap.</p>
            </div>
            <div class="welcome-date">
                <div>Hari ini</div>
                <div class="date" id="current-date"></div>
            </div>
        </div>
        <head>
    @auth
        <meta name="user-id" content="{{ Auth::user()->id_sertifikat }}">
    @else
        <meta name="user-id" content=""> 
        <script>
            // If you want to force a redirect to login if no user is authenticated
            // window.location.href = '/login'; 
        </script>
    @endauth

</head>
        <div class="side-by-side">
                <!-- Statistik Presensi Siswa (Existing content) -->
                <div class="dashboard-content">
                    <div class="content-header">
                        <div class="content-title">
                            <div class="icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            Statistik Presensi
                        </div>
                    </div>
                    <div class="chart-container">
                        <!-- Monthly Summary -->
                        <div class="monthly-summary">
                            <div class="summary-header">
                                <h3>Ringkasan Bulan Ini</h3>
                                <div class="month-selector">
                                    <button class="month-btn" onclick="changeMonth(-1)">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <span id="currentMonthDisplay"></span>
                                    <button class="month-btn" onclick="changeMonth(1)">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="summary-grid">
                                <div class="summary-card summary-total">
                                    <div class="summary-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="summary-info">
                                        <div class="summary-number" id="totalDays">0</div>
                                        <div class="summary-label">Total Hari</div>
                                    </div>
                                </div>

                                <div class="summary-card summary-present">
                                    <div class="summary-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="summary-info">
                                        <div class="summary-number" id="presentDays">0</div>
                                        <div class="summary-label">Hadir</div>
                                        <div class="summary-percentage" id="presentPercentage">0%</div>
                                    </div>
                                </div>

                                <div class="summary-card summary-absent">
                                    <div class="summary-icon">
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                    <div class="summary-info">
                                        <div class="summary-number" id="absentDays">0</div>
                                        <div class="summary-label">Alpha</div>
                                        <div class="summary-percentage" id="absentPercentage">0%</div>
                                    </div>
                                </div>

                                <div class="summary-card summary-permission">
                                    <div class="summary-icon">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="summary-info">
                                        <div class="summary-number" id="permissionDays">0</div>
                                        <div class="summary-label">Izin</div>
                                        <div class="summary-percentage" id="permissionPercentage">0%</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Chart -->
                        <div class="chart-wrapper">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Presensi Harian (Existing content) -->
                <div class="dashboard-content">
        {{-- Bagian Header Dashboard --}}
        <div class="content-header">
            <div class="content-title">
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
                Presensi Harian
            </div>
        </div>
{{-- Tombol Aksi untuk Membuka Riwayat Lengkap --}}
<div class="content-action">
            <a href="#" class="content-action-link" id="showAttendancePopup">
                <span>Riwayat Lengkap</span>
                <i class="fas fa-history"></i>
            </a>
        </div>
        {{-- Tempat penyimpanan ID Sertifikat untuk JavaScript --}}
        @if(isset($idSertifikat) && !empty($idSertifikat))
            <div id="studentData" data-id-sertifikat="{{ $idSertifikat }}"></div>
        @else
            <div id="studentData" data-id-sertifikat="">
                <p style="color: red; text-align: center;"> </p>
            </div>
        @endif
        {{-- Tampilan Waktu Saat Ini --}}
        <div class="current-time" id="currentTime">
            <i class="fas fa-clock"></i>
            <span id="timeDisplay"></span>
        </div>

        {{-- Header Status Presensi Hari Ini (Tanggal & Status) --}}
        <div class="attendance-header">
            <div class="attendance-date" id="todayDate"></div>
            <div class="attendance-status">
                <div class="status-badge" id="todayStatus">
                    <i class="fas fa-question-circle"></i>
                    Memuat status...
                </div>
            </div>
        </div>
        
        {{-- Form Presensi --}}
        <div class="attendance-form" id="attendanceForm">
            <div class="form-group">
                <label class="form-label" for="location">
                    <i class="fas fa-map-marker-alt"></i>
                    Lokasi Presensi
                </label>
                <input type="text" class="form-control" id="location" placeholder="Mendapatkan lokasi..." readonly>
            </div>

            <div class="form-group">
                <label class="form-label" for="notes">
                    <i class="fas fa-comment"></i>
                    Keterangan (Opsional)
                </label>
                <textarea class="form-control" id="notes" rows="3" placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
            </div>

            <div class="btn-group">
                <button class="btn btn-primary" id="btnHadir" data-status="Hadir">
                    <i class="fas fa-check"></i>
                    Hadir
                </button>
                <button class="btn btn-warning" id="btnIzin" data-status="Izin">
                    <i class="fas fa-exclamation-triangle"></i>
                    Izin
                </button>
            </div>
        </div>

    </div> {{-- End of dashboard-content --}}

    {{-- Modal Riwayat Absen Magang Lengkap --}}
    <div id="attendanceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Riwayat Absen Magang</h2>
                <span class="close-button" id="closeModalBtn">&times;</span>
            </div>
            <div class="attendance-list">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody id="attendanceTableBody">
                        {{-- Data akan dimuat di sini oleh AJAX --}}
                        <tr><td colspan="4" style="text-align: center; color: #777;">Klik "Riwayat Lengkap" untuk memuat data.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>

    <!-- Message Box -->
    <div id="messageBox" class="message-box"></div>
        
        <div class="col-12 mt-4"> 
            <div class="card h-100 announcements-section"> 
                <h2 class="section-header">
                    <i class="fas fa-bullhorn"></i> Pengumuman Terbaru
                </h2>
                @if($pengumumans->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <h3>Belum ada pengumuman untuk Anda.</h3>
                        <p>Mohon cek kembali nanti.</p>
                    </div>
                @else
                    <div class="announcements-grid">
                        @foreach($pengumumans as $pengumuman)
                            <div class="announcement-card" data-bs-toggle="modal" data-bs-target="#announcementModal{{ $pengumuman->id }}">
                                <div class="card-title">{{ $pengumuman->title }}</div>
                                @if($pengumuman->type)
                                    <span class="badge bg-primary">{{ $pengumuman->type }}</span>
                                @endif
                                <div class="card-content">
                                    {{ Str::limit($pengumuman->content, 100) }}
                                </div>
                                <div class="card-date">
                                    <i class="fas fa-calendar"></i> {{ $pengumuman->published_at ? $pengumuman->published_at->format('d F Y') : ($pengumuman->created_at ? $pengumuman->created_at->format('d F Y') : '-') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div> 
    
    {{-- Modals untuk Pengumuman Lengkap --}}
    @if(!$pengumumans->isEmpty())
        @foreach($pengumumans as $pengumuman)
            <div class="modal fade" id="announcementModal{{ $pengumuman->id }}" tabindex="-1" aria-labelledby="announcementModalLabel{{ $pengumuman->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="announcementModalLabel{{ $pengumuman->id }}">{{ $pengumuman->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted small">
                                <i class="fas fa-calendar-alt me-1"></i> {{ $pengumuman->published_at ? $pengumuman->published_at->format('d F Y H:i') : ($pengumuman->created_at ? $pengumuman->created_at->format('d F Y H:i') : '-') }}
                                @if($pengumuman->type)
                                    <span class="badge bg-info ms-2">{{ $pengumuman->type }}</span>
                                @endif
                            </p>
                            <p>{!! nl2br(e($pengumuman->content)) !!}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</main>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set tanggal hari ini dengan format lokal Indonesia
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const today = new Date();
    document.getElementById('current-date').textContent = today.toLocaleDateString('id-ID', options);
});

// --- Data Presensi & Fungsionalitas Utama ---

// Konfigurasi API
const API_CONFIG = {
    baseUrl: '/attendance',
    endpoints: {
        get: '/get',
        save: '/save',
        getStats: '/stats',
        getHistory: '/history',
        getFullHistory: '/full-history' // Akan menggunakan GET method
    }
};

// Data presensi lokal (cache)
let attendanceData = {};
let currentUserId = null; // id_sertifikat

// Variabel global untuk tanggal dan chart
let currentDate = new Date();
let currentMonth = currentDate.getMonth();
let currentYear = currentDate.getFullYear();
let attendanceChart; // Untuk chart presensi bulanan

// Nama bulan dalam bahasa Indonesia

// Nama hari dalam bahasa Indonesia
const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const monthNames = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

// Inisialisasi aplikasi
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    updateCurrentTime();
    setInterval(updateCurrentTime, 1000); // Update waktu setiap detik
    getUserLocation(); // Coba dapatkan lokasi saat inisialisasi
    initializeModal(); // Inisialisasi modal riwayat lengkap
});

/**
 * Menginisialisasi aplikasi presensi.
 * Mendapatkan ID pengguna, memuat data, dan memperbarui UI.
 */
async function initializeApp() {
    // Ambil id_sertifikat
    currentUserId = getUserId();
    
    console.log('initializeApp: currentUserId is', currentUserId); // Debugging

    if (!currentUserId || currentUserId === 'null' || currentUserId === 'undefined' || currentUserId.trim() === '') {
        showMessage('ID Sertifikat tidak ditemukan. Silakan login kembali.', 'error');
        console.error('ID Sertifikat tidak valid atau kosong:', currentUserId);
        return; // Hentikan inisialisasi jika ID tidak valid
    }

    showMessage('Memuat data presensi...', 'info');
    
    try {
        await loadAttendanceData(); // Muat data presensi untuk bulan dan tahun saat ini
        updateMonthDisplay();
        updateStatistics();
        createChart(); // Buat chart presensi bulanan
        updateTodayAttendance();
        updateAttendanceHistory();
        hideMessage();
    } catch (error) {
        console.error('Error initializing app:', error);
        showMessage('Gagal memuat data presensi. Coba refresh halaman.', 'error');
    }
}

/**
 * Mendapatkan ID pengguna (id_sertifikat) dari berbagai sumber dengan prioritas.
 * Prioritas: Data Attribute (dari Blade) > URL Parameter > Meta Tag > Session Storage > Local Storage.
 */
function getUserId() {
    // 1. Prioritas tertinggi: Data Attribute dari elemen HTML (#studentData) yang di-render Blade
    const studentDataElement = document.getElementById('studentData');
    if (studentDataElement) {
        const fromDataAttr = studentDataElement.dataset.idSertifikat;
        if (fromDataAttr && fromDataAttr.trim() !== '' && fromDataAttr !== 'null' && fromDataAttr !== 'undefined') {
            sessionStorage.setItem('id_sertifikat', fromDataAttr); // Simpan ke session untuk navigasi
            console.log('getUserId: Found from data attribute', fromDataAttr);
            return fromDataAttr;
        }
    }

    // 2. Prioritas kedua: URL parameter (biasanya untuk debugging atau deep linking)
    const urlParams = new URLSearchParams(window.location.search);
    const fromUrl = urlParams.get('id_sertifikat');
    if (fromUrl) {
        sessionStorage.setItem('id_sertifikat', fromUrl);
        console.log('getUserId: Found from URL param', fromUrl);
        return fromUrl;
    }

    // 3. Prioritas ketiga: Meta tag (jika ada)
    const metaTag = document.querySelector('meta[name="user-id"]');
    if (metaTag) {
        const userIdFromMeta = metaTag.getAttribute('content');
        if (userIdFromMeta && userIdFromMeta.trim() !== '' && userIdFromMeta !== 'null' && userIdFromMeta !== 'undefined') {
            sessionStorage.setItem('id_sertifikat', userIdFromMeta);
            console.log('getUserId: Found from meta tag', userIdFromMeta);
            return userIdFromMeta;
        }
    }

    // 4. Prioritas keempat: Session storage (untuk mempertahankan ID selama sesi)
    const fromSession = sessionStorage.getItem('id_sertifikat');
    if (fromSession) {
        console.log('getUserId: Found from session storage', fromSession);
        return fromSession;
    }

    // 5. Prioritas terakhir: Local storage (kurang disarankan untuk ID sensitif tanpa login ulang)
    const fromLocal = localStorage.getItem('id_sertifikat');
    if (fromLocal) {
        console.log('getUserId: Found from local storage', fromLocal);
        return fromLocal;
    }

    console.warn('getUserId: No valid user ID found from any source. User might not be logged in or ID not passed correctly from backend.');
    return null;
}

/**
 * Memuat data presensi untuk bulan dan tahun yang sedang aktif dari API.
 * Data di-cache secara lokal di `attendanceData`.
 */
async function loadAttendanceData() {
    if (!currentUserId) {
        console.warn('loadAttendanceData: No currentUserId available. Cannot load data.');
        return;
    }

    // Ambil CSRF Token dari meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrfToken) {
        console.error('CSRF token not found. Please ensure <meta name="csrf-token" content="{{ csrf_token() }}"> is in your Blade layout.');
        showMessage('CSRF token tidak ditemukan. Pastikan meta tag ada di HTML.', 'error');
        return; // Hentikan proses jika token tidak ada
    }

    try {
        const response = await fetch(`${API_CONFIG.baseUrl}${API_CONFIG.endpoints.get}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken // Tambahkan CSRF token di sini
            },
            body: JSON.stringify({
                id_sertifikat: currentUserId,
                year: currentYear,
                month: currentMonth + 1 // Bulan API biasanya 1-indexed
            })
        });

        if (!response.ok) {
            const errorBody = await response.json();
            throw new Error(errorBody.message || `HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        
        if (result.success) {
            // Strukturkan data sesuai format lokal {tahun: {bulan: [record1, record2]}}
            if (!attendanceData[currentYear]) {
                attendanceData[currentYear] = {};
            }
            // Pastikan result.data adalah array, fallback ke array kosong jika null/undefined
            attendanceData[currentYear][currentMonth + 1] = result.data || []; 
            console.log(`Attendance data loaded for ${currentMonth + 1}/${currentYear}:`, attendanceData[currentYear][currentMonth + 1]);
        } else {
            throw new Error(result.message || 'Gagal memuat data presensi dari server.');
        }
    } catch (error) {
        console.error('Error loading attendance data:', error);
        // Fallback ke data lokal yang mungkin sudah ada (jika ini bukan load pertama)
        if (!attendanceData[currentYear]) {
            attendanceData[currentYear] = {};
        }
        if (!attendanceData[currentYear][currentMonth + 1]) {
            attendanceData[currentYear][currentMonth + 1] = [];
        }
        throw error; // Propagate error for initializeApp to handle
    }
}

/**
 * Menyimpan data presensi baru ke database melalui API.
 * @param {object} attendanceRecord - Objek data presensi yang akan disimpan.
 */
async function saveAttendanceToDatabase(attendanceRecord) {
    if (!currentUserId) {
        throw new Error('ID Sertifikat tidak tersedia. Gagal menyimpan presensi.');
    }

    // Ambil CSRF Token dari meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrfToken) {
        console.error('CSRF token not found. Please ensure <meta name="csrf-token" content="{{ csrf_token() }}"> is in your Blade layout.');
        showMessage('CSRF token tidak ditemukan. Pastikan meta tag ada di HTML.', 'error');
        return; // Hentikan proses jika token tidak ada
    }

    try {
        const response = await fetch(`${API_CONFIG.baseUrl}${API_CONFIG.endpoints.save}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken // Tambahkan CSRF token di sini
            },
            body: JSON.stringify({
                id_sertifikat: currentUserId, // Pastikan ID dikirim
                ...attendanceRecord
            })
        });

        if (!response.ok) {
            const errorBody = await response.json();
            throw new Error(errorBody.message || `HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Gagal menyimpan presensi ke database.');
        }

        return result; // Mengembalikan respons sukses dari server
    } catch (error) {
        console.error('Error saving attendance:', error);
        throw error;
    }
}

/**
 * Memuat statistik presensi untuk bulan dan tahun yang sedang aktif dari API.
 * @returns {object} Statistik presensi (hadir, alpha, izin, persentase).
 */
async function loadStatistics() {
    if (!currentUserId) {
        console.warn('loadStatistics: No currentUserId available. Calculating local stats.');
        return calculateLocalStatistics();
    }

    // Ambil CSRF Token dari meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrfToken) {
        console.error('CSRF token not found. Please ensure <meta name="csrf-token" content="{{ csrf_token() }}"> is in your Blade layout.');
        showMessage('CSRF token tidak ditemukan. Pastikan meta tag ada di HTML.', 'error');
        return; // Hentikan proses jika token tidak ada
    }

    try {
        const response = await fetch(`${API_CONFIG.baseUrl}${API_CONFIG.endpoints.getStats}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken // Tambahkan CSRF token di sini
            },
            body: JSON.stringify({
                id_sertifikat: currentUserId,
                year: currentYear,
                month: currentMonth + 1
            })
        });

        if (!response.ok) {
             const errorBody = await response.json();
             throw new Error(errorBody.message || `HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        if (result.success) {
            return result.data;
        } else {
            throw new Error(result.message || 'Gagal memuat statistik dari server.');
        }
    } catch (error) {
        console.error('Error loading statistics from API, falling back to local calculation:', error);
        return calculateLocalStatistics(); // Fallback ke perhitungan lokal
    }
}

/**
 * Mengambil riwayat presensi lengkap dari server untuk modal pop-up.
 * @param {string} userId - ID pengguna (id_sertifikat) yang riwayatnya ingin diambil.
 */
async function fetchFullAttendanceHistory(userId) {
    const attendanceTableBody = document.getElementById('attendanceTableBody');
    if (!attendanceTableBody) {
        console.error("Elemen 'attendanceTableBody' tidak ditemukan untuk riwayat lengkap. Pastikan ID HTML sudah benar.");
        return;
    }

    // Tampilkan pesan loading di tabel
    attendanceTableBody.innerHTML = '<tr><td colspan="4" style="text-align: center;">Memuat riwayat lengkap...</td></tr>';

    // Validasi ID pengguna
    if (!userId || userId === 'null' || userId.trim() === '') {
        attendanceTableBody.innerHTML = '<tr><td colspan="4" style="color: red; text-align: center;">ID Sertifikat tidak ditemukan. Tidak dapat memuat riwayat presensi.</td></tr>';
        console.error('fetchFullAttendanceHistory: ID Sertifikat tidak valid atau kosong:', userId);
        return;
    }

    try {
        // Membangun URL dengan query parameters untuk GET request
        const url = new URL(`${window.location.origin}${API_CONFIG.baseUrl}${API_CONFIG.endpoints.getFullHistory}`);
        url.searchParams.append('id_sertifikat', userId);

        const response = await fetch(url.toString(), {
            method: 'GET', // Metode GET
            headers: {
                'X-Requested-With': 'XMLHttpRequest', // Memberi tahu server ini adalah AJAX request
                // Untuk GET request, CSRF token tidak diperlukan di header
            }
            // Penting: Tidak boleh ada 'body' di GET request!
        });

        if (!response.ok) {
            let errorMessageDetail = `Status: ${response.status}`;
            try {
                const errorData = await response.json();
                if (errorData.message) errorMessageDetail = errorData.message;
                else if (errorData.error) errorMessageDetail = errorData.error;
            } catch (jsonError) {
                const responseText = await response.text();
                if (responseText) errorMessageDetail += `. Detail: ${responseText.substring(0, 100)}...`;
            }
            throw new Error(`Kesalahan HTTP! ${errorMessageDetail}`);
        }

        const apiResponse = await response.json();
        attendanceTableBody.innerHTML = ''; // Kosongkan placeholder loading setelah respons

        if (apiResponse.success && apiResponse.data && apiResponse.data.length > 0) {
            // Iterasi melalui setiap record data dan tambahkan ke tabel
            apiResponse.data.forEach(record => {
                // Data 'tanggal', 'status', 'keterangan', 'time' diharapkan sudah diformat dari Laravel
                let statusClass = '';
                let statusIcon = '';
                const status = record.status || '-'; // Pastikan ada fallback jika status kosong

                // Menentukan kelas CSS dan ikon berdasarkan status
                switch(status) {
                    case 'Hadir':
                        statusClass = 'status-present';
                        statusIcon = '<i class="fas fa-check-circle"></i>';
                        break;
                    case 'Alpha':
                        statusClass = 'status-absent';
                        statusIcon = '<i class="fas fa-times-circle"></i>';
                        break;
                    case 'Izin':
                        statusClass = 'status-permission';
                        statusIcon = '<i class="fas fa-exclamation-triangle"></i>';
                        break;
                    default:
                        statusClass = 'status-pending';
                        statusIcon = '<i class="fas fa-question-circle"></i>';
                }

                // Membuat baris tabel baru
                const row = `
                    <tr>
                        <td>${record.tanggal}</td>
                        <td class="${statusClass}">${statusIcon} ${status}</td>
                        <td>${record.keterangan || '-'}</td>
                        <td>${record.time || '-'}</td>
                    </tr>
                `;
                attendanceTableBody.innerHTML += row; // Tambahkan baris ke body tabel
            });
        } else {
            // Tampilkan pesan jika tidak ada data ditemukan
            attendanceTableBody.innerHTML = `<tr><td colspan="4" style="text-align: center;">${apiResponse.message || 'Tidak ada riwayat presensi ditemukan.'}</td></tr>`;
        }
    } catch (error) {
        console.error('Gagal mengambil riwayat presensi lengkap:', error);
        attendanceTableBody.innerHTML = `<tr><td colspan="4" style="color: red; text-align: center;">Gagal memuat riwayat: ${error.message}</td></tr>`;
    }
}

/**
 * Inisialisasi modal riwayat lengkap
 */
function initializeModal() {
    const showAttendancePopupBtn = document.getElementById('showAttendancePopup');
    const attendanceModal = document.getElementById('attendanceModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const attendanceTableBody = document.getElementById('attendanceTableBody');

    // Validasi elemen HTML penting untuk modal
    if (showAttendancePopupBtn && attendanceModal && closeModalBtn && attendanceTableBody) {
        showAttendancePopupBtn.addEventListener('click', function(event) {
            event.preventDefault(); // Mencegah link meloncat
            attendanceModal.style.display = 'flex'; // Tampilkan modal (menggunakan flex untuk centering)

            // Ambil ID pengguna sebelum memuat data
            const userId = getUserId();
            if (userId) {
                fetchFullAttendanceHistory(userId); // Panggil fungsi untuk mengambil data lengkap
            } else {
                // Jika ID tidak ditemukan, tampilkan pesan error di modal
                attendanceTableBody.innerHTML = '<tr><td colspan="4" style="color: red; text-align: center;">ID Sertifikat tidak ditemukan. Tidak dapat memuat riwayat presensi.</td></tr>';
                console.error('ID Sertifikat tidak valid saat mencoba membuka modal:', userId);
            }
        });

        closeModalBtn.addEventListener('click', function() {
            attendanceModal.style.display = 'none';
            attendanceTableBody.innerHTML = ''; // Kosongkan tabel saat modal ditutup
        });

        // Tutup modal jika mengklik di luar area konten modal
        window.addEventListener('click', function(event) {
            if (event.target === attendanceModal) {
                attendanceModal.style.display = 'none';
                attendanceTableBody.innerHTML = '';
            }
        });
    } else {
        console.warn("Salah satu elemen HTML untuk modal riwayat lengkap tidak ditemukan. Fungsionalitas modal mungkin tidak bekerja.");
        if (showAttendancePopupBtn) {
            showAttendancePopupBtn.style.display = 'none'; // Sembunyikan tombol jika modal tidak berfungsi
        }
    }
}

/**
 * Memperbarui tampilan waktu dan tanggal saat ini.
 */
function updateCurrentTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
    
    const timeDisplay = document.getElementById('timeDisplay');
    if (timeDisplay) {
        timeDisplay.textContent = timeString;
    }

    const todayDate = document.getElementById('todayDate');
    if (todayDate) {
        const dateString = `${dayNames[now.getDay()]}, ${now.getDate()} ${monthNames[now.getMonth()]} ${now.getFullYear()}`;
        todayDate.textContent = dateString;
    }
}

/**
 * Mendapatkan lokasi geografis pengguna.
 */
function getUserLocation() {
    const locationInput = document.getElementById('location');
    if (!locationInput) return;

    locationInput.value = 'Mendeteksi lokasi...'; // Tampilkan status deteksi

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                locationInput.value = `Lokasi Terdeteksi (${lat.toFixed(6)}, ${lng.toFixed(6)})`;
            },
            function(error) {
                locationInput.value = 'Lokasi tidak dapat dideteksi';
                console.error('Error getting location:', error.message);
                showMessage('Gagal mendeteksi lokasi. Pastikan izin lokasi diberikan.', 'error');
            },
            {
                enableHighAccuracy: true, // Coba dapatkan lokasi yang lebih akurat
                timeout: 5000,           // Batas waktu 5 detik
                maximumAge: 0            // Jangan gunakan cache lokasi lama
            }
        );
    } else {
        locationInput.value = 'Geolocation tidak didukung oleh browser Anda';
        showMessage('Browser Anda tidak mendukung Geolocation.', 'error');
    }
}

/**
 * Mengubah bulan yang ditampilkan di kalender dan memuat ulang data.
 * @param {number} direction - -1 untuk bulan sebelumnya, 1 untuk bulan berikutnya.
 */
async function changeMonth(direction) {
    currentMonth += direction;
    
    if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    } else if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    }
    
    showMessage('Memuat data bulan...', 'info');
    
    try {
        await loadAttendanceData();
        updateMonthDisplay();
        updateStatistics();
        updateChart(); // Perbarui chart presensi bulanan
        hideMessage();
    } catch (error) {
        showMessage('Gagal memuat data bulan tersebut.', 'error');
    }
}

/**
 * Memperbarui teks tampilan bulan dan tahun.
 */
function updateMonthDisplay() {
    const monthDisplay = document.getElementById('currentMonthDisplay');
    if (monthDisplay) {
        monthDisplay.textContent = `${monthNames[currentMonth]} ${currentYear}`;
    }
}

/**
 * Memperbarui statistik presensi di UI.
 */
async function updateStatistics() {
    try {
        const stats = await loadStatistics();
        
        if (stats) {
            updateElementText('totalDays', stats.totalDays || '0');
            updateElementText('presentDays', stats.presentDays || '0');
            updateElementText('absentDays', stats.absentDays || '0');
            updateElementText('permissionDays', stats.permissionDays || '0');
            updateElementText('presentPercentage', (stats.presentPercentage || 0) + '%');
            updateElementText('absentPercentage', (stats.absentPercentage || 0) + '%');
            updateElementText('permissionPercentage', (stats.permissionPercentage || 0) + '%');
        } else {
            // Jika stats null/undefined, set ke 0 atau nilai default
            updateElementText('totalDays', '0');
            updateElementText('presentDays', '0');
            updateElementText('absentDays', '0');
            updateElementText('permissionDays', '0');
            updateElementText('presentPercentage', '0%');
            updateElementText('absentPercentage', '0%');
            updateElementText('permissionPercentage', '0%');
        }
    } catch (error) {
        console.error('Error updating statistics:', error);
        // Statistik mungkin sudah diatur ke 0 oleh blok catch di loadStatistics
    }
}

/**
 * Menghitung statistik presensi dari data lokal (sebagai fallback).
 * @returns {object} Statistik presensi.
 */
function calculateLocalStatistics() {
    const monthData = getMonthData(currentYear, currentMonth + 1);
    
    const totalDays = monthData.length;
    const presentDays = monthData.filter(d => d.status === 'Hadir').length;
    const absentDays = monthData.filter(d => d.status === 'Alpha').length;
    const permissionDays = monthData.filter(d => d.status === 'Izin').length;
    
    const presentPercentage = totalDays > 0 ? Math.round((presentDays / totalDays) * 100) : 0;
    const absentPercentage = totalDays > 0 ? Math.round((absentDays / totalDays) * 100) : 0;
    const permissionPercentage = totalDays > 0 ? Math.round((permissionDays / totalDays) * 100) : 0;

    return {
        totalDays,
        presentDays,
        absentDays,
        permissionDays,
        presentPercentage,
        absentPercentage,
        permissionPercentage
    };
}

/**
 * Fungsi helper untuk memperbarui teks elemen HTML berdasarkan ID.
 * @param {string} id - ID elemen.
 * @param {string} text - Teks yang akan dimasukkan.
 */
function updateElementText(id, text) {
    const element = document.getElementById(id);
    if (element) {
        element.textContent = text;
    }
}

/**
 * Mendapatkan data presensi untuk bulan dan tahun tertentu dari cache lokal.
 * @param {number} year - Tahun.
 * @param {number} month - Bulan (1-indexed).
 * @returns {Array} Daftar catatan presensi.
 */
function getMonthData(year, month) {
    if (attendanceData[year] && attendanceData[year][month]) {
        return attendanceData[year][month];
    }
    return [];
}

/**
 * Membuat atau memperbarui chart presensi bulanan.
 */
function createChart() {
    const ctx = document.getElementById('attendanceChart');
    if (!ctx) return;

    const monthData = getMonthData(currentYear, currentMonth + 1);
    
    const presentCount = monthData.filter(d => d.status === 'Hadir').length;
    const absentCount = monthData.filter(d => d.status === 'Alpha').length;
    const permissionCount = monthData.filter(d => d.status === 'Izin').length;

    // Hancurkan chart yang ada sebelum membuat yang baru untuk mencegah duplikasi
    if (attendanceChart) {
        attendanceChart.destroy();
    }

    attendanceChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Alpha', 'Izin'],
            datasets: [{
                data: [presentCount, absentCount, permissionCount],
                backgroundColor: [
                    '#28a745', // Hadir (Green)
                    '#dc3545', // Alpha (Red)
                    '#ffc107'  // Izin (Yellow/Orange)
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                title: { // Tambahkan judul chart
                    display: true,
                    text: 'Statistik Presensi Bulan Ini'
                }
            }
        }
    });
}

/**
 * Memperbarui data pada chart presensi bulanan yang sudah ada.
 */
function updateChart() {
    if (attendanceChart) {
        const monthData = getMonthData(currentYear, currentMonth + 1);
        
        const presentCount = monthData.filter(d => d.status === 'Hadir').length;
        const absentCount = monthData.filter(d => d.status === 'Alpha').length;
        const permissionCount = monthData.filter(d => d.status === 'Izin').length;

        attendanceChart.data.datasets[0].data = [presentCount, absentCount, permissionCount];
        attendanceChart.update();
    }
}

/**
 * Memperbarui status presensi untuk hari ini di UI.
 */
function updateTodayAttendance() {
    const today = new Date();
    const todayString = today.toISOString().split('T')[0];
    
    const todayData = findAttendanceByDate(todayString);
    const statusElement = document.getElementById('todayStatus');
    const btnHadir = document.getElementById('btnHadir');
    const btnIzin = document.getElementById('btnIzin');
    
    if (todayData) {
        // Sudah presensi
        updateStatusBadge(statusElement, todayData.status);
        disableAttendanceForm();
        if (btnHadir) btnHadir.style.display = 'none';
        if (btnIzin) btnIzin.style.display = 'none';
    } else {
        // Belum presensi
        if (statusElement) {
            statusElement.innerHTML = '<i class="fas fa-question-circle"></i> Belum Presensi';
            statusElement.className = 'status-badge status-pending';
        }
        enableAttendanceForm();
        if (btnHadir) btnHadir.style.display = '';
        if (btnIzin) btnIzin.style.display = '';
    }
}

/**
 * Memperbarui tampilan badge status.
 * @param {HTMLElement} element - Elemen badge status.
 * @param {string} status - Status presensi (Hadir, Alpha, Izin).
 */
function updateStatusBadge(element, status) {
    if (!element) return;
    let icon, className;
    
    switch(status) {
        case 'Hadir':
            icon = 'fas fa-check-circle';
            className = 'status-badge status-present';
            break;
        case 'Alpha':
            icon = 'fas fa-times-circle';
            className = 'status-badge status-absent';
            break;
        case 'Izin':
            icon = 'fas fa-exclamation-triangle';
            className = 'status-badge status-permission';
            break;
        default:
            icon = 'fas fa-question-circle';
            className = 'status-badge status-pending';
    }
    
    element.innerHTML = `<i class="${icon}"></i> ${status}`;
    element.className = className;
}

/**
 * Mencari catatan presensi berdasarkan tanggal dalam data lokal.
 * @param {string} dateString - Tanggal dalam format 'YYYY-MM-DD'.
 * @returns {object|null} Catatan presensi atau null jika tidak ditemukan.
 */
function findAttendanceByDate(dateString) {
    const targetDate = new Date(dateString);
    const targetYear = targetDate.getFullYear();
    const targetMonth = targetDate.getMonth() + 1; // getMonth() is 0-indexed

    if (attendanceData[targetYear] && attendanceData[targetYear][targetMonth]) {
        return attendanceData[targetYear][targetMonth].find(record => record.date === dateString);
    }
    return null;
}

/**
 * Menonaktifkan form presensi.
 */
function disableAttendanceForm() {
    const form = document.getElementById('attendanceForm');
    if (form) {
        const buttons = form.querySelectorAll('button');
        const textarea = form.querySelector('textarea');
        const locationInput = document.getElementById('location');
        
        buttons.forEach(btn => {
            btn.disabled = true;
            btn.style.opacity = '0.6';
            btn.style.cursor = 'not-allowed';
        });
        
        if (textarea) {
            textarea.disabled = true;
        }
        if (locationInput) {
            locationInput.disabled = true;
        }
    }
}

/**
 * Mengaktifkan form presensi.
 */
function enableAttendanceForm() {
    const form = document.getElementById('attendanceForm');
    if (form) {
        const buttons = form.querySelectorAll('button');
        const textarea = form.querySelector('textarea');
        const locationInput = document.getElementById('location');
        
        buttons.forEach(btn => {
            btn.disabled = false;
            btn.style.opacity = '1';
            btn.style.cursor = 'pointer';
        });
        
        if (textarea) {
            textarea.disabled = false;
        }
        if (locationInput) {
            locationInput.disabled = false;
        }
    }
}

/**
 * Fungsi untuk menandai presensi (Hadir/Izin).
 * @param {string} status - Status presensi ('Hadir' atau 'Izin').
 */
async function markAttendance(status) {
    if (!currentUserId || currentUserId === 'null' || currentUserId === 'undefined' || currentUserId.trim() === '') {
        showMessage('ID Sertifikat tidak valid. Silakan refresh halaman atau login kembali.', 'error');
        console.error('markAttendance: currentUserId tidak valid:', currentUserId);
        return;
    }

    const locationInput = document.getElementById('location');
    const location = locationInput ? locationInput.value.trim() : '';
    const notes = document.getElementById('notes').value.trim();
    const today = new Date();
    const todayString = today.toISOString().split('T')[0]; // Format YYYY-MM-DD
    const hours = String(today.getHours()).padStart(2, '0');
    const minutes = String(today.getMinutes()).padStart(2, '0');
    const seconds = String(today.getSeconds()).padStart(2, '0');
    const timeString = `${hours}:${minutes}:${seconds}`;

    // Validasi lokasi
    if (!location || location === 'Lokasi tidak dapat dideteksi' || location === 'Geolocation tidak didukung oleh browser Anda') {
        showMessage('Lokasi tidak valid atau belum terdeteksi. Pastikan Anda mengizinkan akses lokasi.', 'error');
        getUserLocation(); // Coba dapatkan lokasi lagi
        return;
    }

    // Cek apakah sudah presensi hari ini
    if (findAttendanceByDate(todayString)) {
        showMessage('Anda sudah melakukan presensi hari ini!', 'warning');
        disableAttendanceForm();
        return;
    }

    // Disable form sementara
    disableAttendanceForm();
    showMessage('Menyimpan presensi...', 'info');

    try {
        const attendanceRecord = {
            date: todayString,
            status: status,
            location: location,
            notes: notes,
            time: timeString,
            timestamp: new Date().toISOString() // Untuk sort di backend jika diperlukan
        };

        console.log('Attempting to save attendance record:', attendanceRecord);
        console.log('Sending with currentUserId:', currentUserId);

        const saveResult = await saveAttendanceToDatabase(attendanceRecord);

        // Update data lokal setelah berhasil disimpan
        const currentMonthNum = today.getMonth() + 1;
        const currentYearForRecord = today.getFullYear();
        
        if (!attendanceData[currentYearForRecord]) {
            attendanceData[currentYearForRecord] = {};
        }
        if (!attendanceData[currentYearForRecord][currentMonthNum]) {
            attendanceData[currentYearForRecord][currentMonthNum] = [];
        }
        
        const existingRecordIndex = attendanceData[currentYearForRecord][currentMonthNum]
            .findIndex(record => record.date === todayString);
        
        if (existingRecordIndex > -1) {
            attendanceData[currentYearForRecord][currentMonthNum][existingRecordIndex] = { 
                ...attendanceData[currentYearForRecord][currentMonthNum][existingRecordIndex], 
                ...attendanceRecord 
            };
        } else {
            attendanceData[currentYearForRecord][currentMonthNum].push(attendanceRecord);
        }

        // Perbarui UI setelah sukses
        updateTodayAttendance();
        updateAttendanceHistory();
        updateStatistics();
        updateChart();

        document.getElementById('notes').value = ''; // Reset notes

        showMessage(`Presensi ${status} berhasil disimpan!`, 'success');

    } catch (error) {
        console.error('Error in markAttendance:', error);
        showMessage(`Gagal menyimpan presensi: ${error.message || 'Terjadi kesalahan tidak dikenal.'}`, 'error');
        enableAttendanceForm(); // Aktifkan kembali form jika gagal
    }
}

/**
 * Memperbarui daftar riwayat presensi terbaru di UI.
 */
async function updateAttendanceHistory() {
    const historyList = document.getElementById('historyList');
    if (!historyList) return;

    historyList.innerHTML = '<div style="text-align: center; color: #888;">Memuat riwayat...</div>';
    try {
        const recentRecords = await loadHistory();

        if (!recentRecords || recentRecords.length === 0) {
            historyList.innerHTML = '<div style="text-align: center; color: #888;">Belum ada riwayat presensi</div>';
            return;
        }

        const historyHTML = recentRecords.map(record => {
            const date = new Date(record.date + 'T00:00:00'); // Tambahkan T00:00:00 untuk hindari masalah timezone
            const dateStr = `${dayNames[date.getDay()]}, ${date.getDate()} ${monthNames[date.getMonth()]}`;
            
            let statusClass = '';
            let statusIcon = '';
            
            switch(record.status) {
                case 'Hadir':
                    statusClass = 'status-present';
                    statusIcon = 'fas fa-check-circle';
                    break;
                case 'Alpha':
                    statusClass = 'status-absent';
                    statusIcon = 'fas fa-times-circle';
                    break;
                case 'Izin':
                    statusClass = 'status-permission';
                    statusIcon = 'fas fa-exclamation-triangle';
                    break;
                default:
                    statusClass = 'status-pending';
                    statusIcon = 'fas fa-question-circle';
            }

            return `
                <div class="history-item">
                    <div class="history-date">${dateStr}</div>
                    <div class="history-status ${statusClass}">
                        <i class="${statusIcon}"></i>
                        ${record.status}
                    </div>
                    <div class="history-time">${record.time || '-'}</div>
                </div>
            `;
        }).join('');

        historyList.innerHTML = historyHTML;
    } catch (error) {
        console.error('Error updating history:', error);
        historyList.innerHTML = '<div style="text-align: center; color: #888;">Gagal memuat riwayat</div>';
    }
}

/**
 * Mendapatkan riwayat presensi dari data lokal (sebagai fallback).
 * Menggabungkan semua catatan dari cache lokal dan mengurutkannya.
 * @returns {Array} 5 catatan presensi terbaru dari cache lokal.
 */
function getLocalHistory() {
    const allRecords = [];
    for (let year in attendanceData) {
        for (let month in attendanceData[year]) {
            allRecords.push(...attendanceData[year][month]);
        }
    }

    // Urutkan berdasarkan tanggal descending
    allRecords.sort((a, b) => new Date(b.date) - new Date(a.date));
    return allRecords.slice(0, 5); // Ambil 5 record terbaru
}

/**
 * Menampilkan pesan notifikasi di UI.
 * @param {string} message - Pesan yang akan ditampilkan.
 * @param {string} type - Tipe pesan ('info', 'success', 'warning', 'error').
 */
function showMessage(message, type = 'info') {
    const messageBox = document.getElementById('messageBox');
    if (messageBox) {
        messageBox.className = 'message-box'; 
        messageBox.textContent = message;

        // Remove existing type classes
        messageBox.classList.remove('message-info', 'message-success', 'message-warning', 'message-error');

        // Add new type class
        messageBox.classList.add(`message-${type}`);
        messageBox.style.display = 'block';

        if (type === 'success' || type === 'info') {
            setTimeout(() => {
                hideMessage();
            }, 5000); // Pesan info/sukses hilang setelah 5 detik
        }
    } else {
        // Fallback jika messageBox tidak ditemukan
        const messageContainer = document.getElementById('messageContainer');
        if (messageContainer) {
            messageContainer.textContent = message;
            messageContainer.className = `message-container ${type}`;
            messageContainer.style.display = 'block';
        } else {
            console.warn(`Message container not found. Message: ${message} (${type})`);
            alert(message); // Fallback terakhir
        }
    }
}

/**
 * Menyembunyikan pesan notifikasi.
 */
function hideMessage() {
    const messageBox = document.getElementById('messageBox');
    if (messageBox) {
        messageBox.style.display = 'none';
    }
    
    const messageContainer = document.getElementById('messageContainer');
    if (messageContainer) {
        messageContainer.style.display = 'none';
    }
}

// Event Listeners untuk tombol navigasi bulan
document.addEventListener('DOMContentLoaded', function() {
    const prevMonthBtn = document.getElementById('prevMonthBtn');
    const nextMonthBtn = document.getElementById('nextMonthBtn');
    const btnHadir = document.getElementById('btnHadir');
    const btnIzin = document.getElementById('btnIzin');
    
    if (prevMonthBtn) {
        prevMonthBtn.addEventListener('click', () => changeMonth(-1));
    }
    
    if (nextMonthBtn) {
        nextMonthBtn.addEventListener('click', () => changeMonth(1));
    }
    
    // Event Listeners untuk tombol presensi
    if (btnHadir) {
        btnHadir.addEventListener('click', () => markAttendance('Hadir'));
    }
    
    if (btnIzin) {
        btnIzin.addEventListener('click', () => {
            const notes = document.getElementById('notes').value.trim();
            if (notes.length < 5) { // Minimal 5 karakter untuk catatan izin
                showMessage('Untuk status Izin, catatan harus diisi minimal 5 karakter.', 'warning');
                return;
            }
            markAttendance('Izin');
        });
    }
    
    // Event Listener untuk tombol debug (jika ada)
    const debugButton = document.getElementById('debugButton');
    if (debugButton) {
        debugButton.addEventListener('click', () => {
            console.log('Attendance Data:', attendanceData);
            console.log('Current User ID:', currentUserId);
            console.log('Current Month:', currentMonth);
            console.log('Current Year:', currentYear);
            showMessage('Data debug logged to console.', 'info');
        });
    }
});

// Fungsi untuk debugging koneksi API
const attendanceDebug = {
    testConnection: async function() {
        showMessage('Testing API connection...', 'info');
        try {
            const response = await fetch(`${API_CONFIG.baseUrl}/test`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const result = await response.json();
            if (response.ok && result.success) {
                showMessage(`API connection successful: ${result.message}`, 'success');
                console.log('API Test Result:', result);
            } else {
                throw new Error(result.message || 'Unknown API test error.');
            }
        } catch (error) {
            console.error('API Test Error:', error);
            showMessage(`API connection failed: ${error.message}`, 'error');
        }
    }
};
</script>
@endsection
