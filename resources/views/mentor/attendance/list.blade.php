@extends('layouts.app')
@section('title', 'Absensi')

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
        font-size: 1.8rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 2rem;
        text-align: left;
        margin-top: 2rem;
        letter-spacing: -0.5px;
    }

    /* Action buttons container */
    .action {
        display: flex;
        gap: 0.35rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Table styling */
    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 1rem;
        background-color: transparent;
        box-shadow: none;
    }

    .table-sm {
        font-size: 0.9rem;
    }

    .table-sm th,
    .table-sm td {
        padding: 0.75rem;
        vertical-align: middle;
        border: none;
        background-color: #fff;
    }

    .table-sm th {
        font-weight: 500;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        font-size: 0.75rem;
    }

    .table-sm tr {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        margin-bottom: 0.5rem;
        transition: all 0.2s ease;
    }

    .table-sm tr:hover {
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        transform: translateY(-1px);
    }

    .table-sm thead tr {
        background-color: #f3f4f6;
        box-shadow: none;
    }

    .table-sm thead th {
        background-color: #f3f4f6;
        color: #4b5563;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
    }

    /* Responsive table */
    @media (max-width: 768px) {
        table.table-sm {
            font-size: 0.8rem;
        }

        .table-sm th,
        .table-sm td {
            padding: 0.5rem;
        }

        .btn-sm {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }

        .action {
            gap: 0.25rem;
        }

        .pagination-sm .page-link {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }

        .pagination-sm .page-item {
            margin: 0 1px;
        }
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

    /* Button styling */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.5rem 0.75rem;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .btn-sm {
        padding: 0.35rem 0.65rem;
        font-size: 0.8rem;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn i {
        font-size: 0.8rem;
    }

    .btn-primary {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }

    .btn-success {
        background-color: #10b981;
        border-color: #10b981;
    }

    .btn-danger {
        background-color: #ef4444;
        border-color: #ef4444;
    }

    .btn-warning {
        background-color: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }

    .btn-info {
        background-color: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }

    /* Loading state for buttons */
    .btn-loading {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .btn-loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        margin: auto;
        border: 2px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Search form */
    .search-form {
        background-color: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        max-width: 300px;
    }

    .search-form:focus-within {
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .search-form input {
        border: none;
        box-shadow: none;
        padding: 0.75rem 1rem;
    }

    .search-form .input-group-text {
        background-color: transparent;
        border: none;
        color: #6b7280;
    }

    /* Alert styling */
    .alert {
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        border: none;
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
    }

    .alert-success {
        background-color: #d1fae5;
        color: #065f46;
    }

    .alert-error {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    .alert-warning {
        background-color: #fef3c7;
        color: #92400e;
    }

    .alert i {
        font-size: 1.25rem;
    }

    .alert-dismissible {
        padding-right: 3rem;
    }

    .alert .btn-close {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        padding: 0.5rem;
        background: none;
        border: none;
        font-size: 1.2rem;
        cursor: pointer;
        opacity: 0.7;
    }

    .alert .btn-close:hover {
        opacity: 1;
    }

    /* Empty state styling */
    .empty-state {
        padding: 3rem 0;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state i {
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

   /* ==================================== */
/* CSS untuk Paginasi                   */
/* ==================================== */

.pagination {
    display: flex;
    justify-content: center; /* Memusatkan paginasi secara horizontal */
    align-items: center;
    list-style: none;
    margin-top: 1.5rem; /* Memberikan jarak dari konten di atasnya */
    padding: 0;
    gap: 0.25rem; /* Jarak antar tombol paginasi */
}

/* Gaya dasar untuk setiap item paginasi (nomor, "Previous", "Next") */
.page-item {
    display: inline-block;
}

.page-link {
    padding: 0.75rem 1rem; /* Padding untuk tombol agar mudah diklik */
    font-size: 1rem;
    color: var(--text-primary);
    background-color: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 0.5rem; /* Sudut membulat */
    text-decoration: none;
    transition: all 0.2s ease; /* Transisi halus untuk efek hover */
    font-weight: 500;
}

/* Efek saat tombol paginasi di-hover */
.page-link:hover {
    color: var(--primary-light);
    background-color: var(--primary-light);
    border-color: var(--primary);
}
.page-link:hover .page-text {
    color: white;
}

/* Gaya untuk tombol paginasi yang sedang aktif */
.page-item.active .page-link {
    background-color: var(--primary);
    border-color: var(--primary);
    color: white;
    cursor: default; /* Nonaktifkan kursor klik */
}

/* Gaya untuk tombol yang dinonaktifkan (disabled) */
.page-item.disabled .page-link {
    color: var(--text-secondary);
    background-color: #e9ecef;
    border-color: var(--border-color);
    cursor: not-allowed; /* Ubah kursor menjadi tidak diizinkan */
    opacity: 0.6;
}

/* Gaya untuk ikon di dalam tombol (seperti '<' dan '>') */
.page-link i {
    font-size: 0.8rem;
    color: var(--text-primary);
}

.page-link:hover i {
    color: white;
}

.page-item.active .page-link i {
    color: white;
}

.page-item.disabled .page-link i {
    color: var(--text-secondary);
}

/* Gaya tambahan untuk teks "Previous" dan "Next" jika ada */
.page-text {
    color: var(--text-primary);
}
    /* Certificate number styling */
    .cert-number {
        font-family: monospace;
        font-size: 0.85rem;
        color: #6b7280;
        font-weight: 600;
    }

    /* Student name styling */
    .student-name {
        font-weight: 500;
        color: #1f2937;
        margin-top: 0.25rem;
    }

    /* Certificate info styling */
    .cert-info {
        line-height: 1.3;
    }

    /* Modal styling improvements */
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

    /* Form improvements */
    .form-control {
        border-radius: 8px;
        border: 1px solid #d1d5db;
        padding: 0.75rem;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
    }

    .form-label {
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-text {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    /* Attendance summary styling */
    .attendance-summary {
        min-width: 200px;
        padding: 0.5rem;
    }

    .attendance-stats {
        display: flex;
        justify-content: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 0.5rem;
    }

    .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.25rem;
        min-width: 35px;
    }

    .stat-item i {
        font-size: 0.875rem;
    }

    .stat-number {
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1;
    }

    .stat-present {
        color: #10b981;
    }

    .stat-permission {
        color: #3b82f6;
    }

    .stat-sick {
        color: #f59e0b;
    }

    .stat-absent {
        color: #ef4444;
    }

    /* Attendance percentage bar */
    .attendance-percentage {
        margin: 0.5rem 0;
    }

    .percentage-bar {
        width: 100%;
        height: 6px;
        background-color: #e5e7eb;
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 0.25rem;
    }

    .percentage-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .percentage-text {
        font-size: 0.7rem;
        color: #6b7280;
        font-weight: 500;
    }

    /* Attendance actions */
    .attendance-actions {
        display: flex;
        gap: 0.25rem;
        justify-content: center;
    }

    .attendance-actions .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.7rem;
    }

    .attendance-actions .btn i {
        font-size: 0.7rem;
    }

    /* Responsive attendance summary */
    @media (max-width: 768px) {
        .attendance-summary {
            min-width: 160px;
            padding: 0.375rem;
        }

        .attendance-stats {
            gap: 0.5rem;
        }

        .stat-item {
            min-width: 28px;
        }

        .stat-item i {
            font-size: 0.75rem;
        }

        .stat-number {
            font-size: 0.65rem;
        }

        .percentage-bar {
            height: 4px;
        }

        .percentage-text {
            font-size: 0.65rem;
        }

        .attendance-actions .btn {
            padding: 0.2rem 0.4rem;
            font-size: 0.65rem;
        }

        .attendance-actions .btn i {
            font-size: 0.65rem;
        }
    }

    /* Hover effects for attendance summary */
    .attendance-summary:hover .percentage-fill {
        background: linear-gradient(90deg, #059669 0%, #10b981 100%);
    }

    .attendance-summary:hover .stat-item {
        transform: scale(1.05);
        transition: transform 0.2s ease;
    }

    /* Status badges */
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.success {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status-badge.warning {
        background-color: #fef3c7;
        color: #92400e;
    }

    .status-badge.danger {
        background-color: #fee2e2;
        color: #b91c1c;
    }
</style>

<h3 class="dashboard-header">Data Absensi Siswa</h3>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Siswa</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm" id="sertifikatTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA SISWA</th>
                            <th>SEKOLAH / UNIVERSITAS</th>
                            <th>JURUSAN</th>
                            <th>BIDANG</th>
                            <th>TANGGAL MULAI</th>
                            <th>TANGGAL SELESAI</th>
                            <th class="text-center">PRESENSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/locale/id.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css" />

<script>
$(document).ready(function() {
    moment.locale('id');

    const table = $('#sertifikatTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('mentor.attendance.data') }}", 
            type: "GET",
            dataType: "json"
        },
        columns: [
            { 
                data: null,
                className: "text-center",
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            // Kolom ID Sertifikat telah dihapus
            { 
                data: "nama_lengkap",
                className: "student-name"
            },
            { 
                data: "asal_sekolah", 
                className: "text-left"
            },
            {
                data: "jurusan",
                className: "text-left"
            },
            {
                data: "bidang",
                className: "text-left"
            },
            {
                data: "tgl_mulai",
                className: "text-center",
                render: function(data, type, row) {
                    return data ? moment(data).format('DD-MM-YYYY') : '-';
                }
            },
            {
                data: "tgl_selesai",
                className: "text-center",
                render: function(data, type, row) {
                    return data ? moment(data).format('DD-MM-YYYY') : '-';
                }
            },
            {
                data: "presensi",
                className: "text-center",
                orderable: false, 
                searchable: false,
                render: function(data, type, row) {
                    if (data && data !== '-') {
                        const parts = data.split(',').map(s => s.trim());
                        let hadir = 0;
                        let izin = 0;
                        let alpa = 0;

                        parts.forEach(part => {
                            if (part.startsWith('Hadir:')) {
                                hadir = parseInt(part.split(':')[1].trim(), 10);
                            } else if (part.startsWith('Izin:')) {
                                izin = parseInt(part.split(':')[1].trim(), 10);
                            } else if (part.startsWith('Alpa:')) {
                                alpa = parseInt(part.split(':')[1].trim(), 10);
                            }
                        });

                        return `
                            <div>
                                <span class="badge bg-success">Hadir: ${hadir}</span>
                                <span class="badge bg-warning">Izin: ${izin}</span>
                                <span class="badge bg-danger">Alpa: ${alpa}</span>
                            </div>
                        `;
                    } else {
                        return '<span class="status-badge absent">Belum Ada Data</span>';
                    }
                }
            }
        ],
        language: {
            processing: '<div class="loading-spinner"></div>Memuat data...',
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            },
            emptyTable: "Tidak ada data yang tersedia",
            zeroRecords: "Tidak ditemukan data yang sesuai"
        },
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        drawCallback: function(settings) {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });
});
</script>
@endsection