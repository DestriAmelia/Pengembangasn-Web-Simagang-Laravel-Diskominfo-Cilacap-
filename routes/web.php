<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MentorAttendanceController;
use Illuminate\Support\Facades\Route;

// --- Login & Register ---
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

Route::get('/keluar', [LoginController::class, 'keluar'])->name('keluar')->middleware('auth');
// Logout route - DIPERBAIKI: menambahkan middleware guest untuk halaman yang tidak perlu auth
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.process');

// Redirect root to login page
Route::redirect('/', '/login');

// Middleware auth - Semua route yang memerlukan autentikasi
Route::middleware(['auth', 'web'])->group(function () {
    // Dashboard (untuk role selain siswa, misal admin/mentor)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/simpanpengumuman', [DashboardController::class, 'simpanpengumuman'])->name('notifikasi');

    ////////////////
    // untuk approve akun siswa oleh mentor
Route::middleware(['auth'])->group(function () {
Route::get('/mentor/fill-data/{id}', [SertifikatController::class, 'showFillForm'])->name('mentor.fillData');
Route::post('/mentor/fill-data/{id}', [SertifikatController::class, 'storeFillData'])->name('mentor.storeFillData');

    // daftar siswa menunggu persetujuan
    Route::get('/mentor/pending', [SertifikatController::class, 'pending'])->name('mentor.pending');

    // // form isi data sertifikat (baru)
    // Route::get('/mentor/fill/{id}', [SertifikatController::class, 'showFillForm'])
    //     ->name('mentor.fillData');
    // Route::post('/mentor/fill/{id}', [SertifikatController::class, 'storeFillData'])
    //     ->name('mentor.storeFillData');


    // tombol approve (aktif kalau sudah ada sertifikat)
    Route::post('/mentor/approve/{id}', [SertifikatController::class, 'approve'])
        ->name('mentor.approve');



        
        
});



    // Rute-rute spesifik untuk Dashboard (Admin/Mentor)
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/siswaaktif', [DashboardController::class, 'siswaAktif'])->name('siswaaktif');
        Route::get('/menunggumagang', [DashboardController::class, 'menungguMagang'])->name('menunggumagang');
        Route::get('/sekolah', [DashboardController::class, 'sekolah'])->name('sekolah');
        Route::get('/siswalulus', [DashboardController::class, 'siswaLulus'])->name('siswalulus');
        Route::get('/statistik-magang', [DashboardController::class, 'statistikMagang'])->name('statistik.magang');
        Route::get('/calendar/full', [DashboardController::class, 'full'])->name('calendar.full');
    });

    // Mentor routes - DIPERBAIKI
    Route::prefix('mentor')->name('mentor.')->group(function () {
        Route::get('/dashboard', [SertifikatController::class, 'dashboard'])->name('dashboard');
        Route::get('/', [SertifikatController::class, 'index'])->name('index');
        Route::get('/create', [SertifikatController::class, 'create'])->name('create');
        Route::post('/', [SertifikatController::class, 'store'])->name('store');
        Route::get('/{sertifikat}/edit', [SertifikatController::class, 'edit'])->name('edit');
        Route::put('/{sertifikat}', [SertifikatController::class, 'update'])->name('update');
        Route::delete('/{sertifikat}', [SertifikatController::class, 'destroy'])->name('destroy');
        Route::get('/cetak-pdf/{sertifikat}', [SertifikatController::class, 'cetakPDF'])->name('cetak-pdf');
        Route::get('/mentor/attendance', [MentorAttendanceController::class, 'index'])->name('mentor.attendance.index');

    // Rute API untuk mengambil data absensi menggunakan DataTables
    Route::get('/api/mentor/attendance', [MentorAttendanceController::class, 'getAttendanceData'])->name('mentor.attendance.data');
    Route::get('/izin', [\App\Http\Controllers\MentorAttendanceController::class, 'izinList'])->name('izin');

    Route::post('/izin/{id}/approve', [\App\Http\Controllers\MentorAttendanceController::class, 'approveIzin'])->name('izin.approve');
    Route::post('/izin/{id}/reject', [\App\Http\Controllers\MentorAttendanceController::class, 'rejectIzin'])->name('izin.reject');
    });


    // Dashboard Siswa - Data Management routes
    Route::prefix('dashboardsiswa')->name('dashboardsiswa.')->group(function () {
        Route::get('/siswaaktif', [SiswaDashboardController::class, 'siswaAktif'])->name('siswaaktif');
        Route::get('/menunggumagang', [SiswaDashboardController::class, 'menungguMagang'])->name('menunggumagang');
        Route::get('/sekolah', [SiswaDashboardController::class, 'sekolah'])->name('sekolah');
        Route::get('/siswalulus', [SiswaDashboardController::class, 'siswaLulus'])->name('siswalulus');
        Route::get('/statistik-magang', [SiswaDashboardController::class, 'statistikMagang'])->name('statistik.magang');
       

        
    });

    // Siswa routes
    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/{id}/nilai', [PenilaianController::class, 'detailNilai'])->name('shownilai');
        

        // Route untuk profil - DIPERBAIKI
        Route::get('/profil', [SiswaDashboardController::class, 'profil'])->name('profil');
        Route::get('/profil/{id}', [SiswaDashboardController::class, 'profilById'])->name('profil.show');
        Route::post('/upload-photo', [SiswaDashboardController::class, 'uploadPhoto'])->name('uploadPhoto');
        Route::get('/pdfs/individual', [SiswaDashboardController::class, 'getIndividualPdfs']);
        // Route untuk nilai - DIPERBAIKI
        Route::get('/nilai', [SiswaDashboardController::class, 'nilai'])->name('nilai');
        Route::get('/nilai/{id}', [SiswaDashboardController::class, 'nilaiById'])->name('nilai.show');
    });

    // Route::get('/siswa/dashboard', 'SiswaDashboardController@dashboard')->middleware('cekrole:siswa');

    // Route::get('/mentor/dashboard', 'SertifikatController@dashboard')->middleware('cekrole:mentor');

    // Sertifikat routes
    Route::prefix('sertifikat')->name('sertifikat.')->group(function () {
        Route::get('/{sertifikat}/cetak', [SertifikatController::class, 'cetak'])->name('cetak');
        Route::get('/{id_sertifikat}/cetak-view', [SertifikatController::class, 'cetakGabungview'])->name('cetak-view');
        Route::get('/{id_sertifikat}/cetak-gabungan', [SertifikatController::class, 'cetakGabung'])->name('cetak-gabungan');
    });

    // User resource
    Route::resource('user', UserController::class)->except(['show']);

    // Penilaian resource
    Route::resource('penilaian', PenilaianController::class)->except(['show']);
    Route::get('/penilaian/cetak/{id_sertifikat}', [PenilaianController::class, 'cetak'])->name('penilaian.cetak');
    Route::get('/export-pdf/{id_sertifikat}', [PenilaianController::class, 'exportToPDF'])->name('export.pdf');
    Route::delete('/penilaian/{id}', [PenilaianController::class, 'destroy'])->name('penilaian.destroy');
    Route::post('/upload-pdf', [PenilaianController::class, 'uploadIndividual'])->name('upload-pdf');
    Route::post('/upload-pdf-individual', [PenilaianController::class, 'uploadIndividual'])->name('pdf.upload.individual');
    Route::get('api/pdfs/individual', [SiswaDashboardController::class, 'getIndividualPdfs']);
    Route::delete('api/pdfs/{Pdfid}', [SiswaDashboardController::class, 'destroy']);


    // Calendar routes
    Route::get('/calendar/full', [DashboardController::class, 'full'])->name('calendar.full');
});
// Route for the main view (assuming your HTML is rendered by a view, e.g., 'announcements.index')
Route::get('/announcements', function () {
    return view('announcements.index'); // Make sure you have a Blade file at resources/views/announcements/index.blade.php
});

// Resource routes for AnnouncementController
// This single line creates routes for index, create, store, show, edit, update, destroy
Route::post('/dashboard/simpanpengumuman', [App\Http\Controllers\DashboardController::class, 'simpanpengumuman'])->name('notifikasi');
// Route untuk halaman pengumuman
Route::get('/dashboard/pengumuman', [DashboardController::class, 'pengumuman'])->name('dashboard.pengumuman');

// Route untuk AJAX operations pengumuman mentor
Route::get('/dashboard/pengumuman/get', [DashboardController::class, 'getAnnouncements'])->name('announcements.get');
Route::post('/dashboard/pengumuman/store', [DashboardController::class, 'simpanpengumuman'])->name('notifikasi');
Route::put('/dashboard/pengumuman/update/{id}', [DashboardController::class, 'updatepengumuman'])->name('announcements.update');
Route::delete('/dashboard/pengumuman/delete/{id}', [DashboardController::class, 'deletepengumuman'])->name('announcements.delete');
Route::get('api/internship-students', [DashboardController::class, 'getInternshipStudentsByDate']);
Route::post('api/tasks/assign', [DashboardController::class, 'assignTask']);
Route::get('api/messages/student', [SiswaDashboardController::class, 'getMessagesForStudent']);
Route::post('api/tasks/{task_id}/mark-as-read', [SiswaDashboardController::class, 'markTaskAsRead']);

Route::prefix('attendance')->group(function () {
    // Ganti 'SiswaDashboardController::class' dengan 'AttendanceController::class'
    // jika Anda tidak memindahkan metodenya
    Route::post('/get', [SiswaDashboardController::class, 'get']);
    Route::post('/save', [SiswaDashboardController::class, 'save']);
    Route::get('/history', [SiswaDashboardController::class, 'history']);
    Route::get('attendance/full-history', [SiswaDashboardController::class, 'getFullHistory']);
    Route::post('/stats', [SiswaDashboardController::class, 'stats']);
    Route::get('/test', [SiswaDashboardController::class, 'testConnection']);
});

Route::get('/getAttendance', [SiswaDashboardController::class, 'getAttendance']);
// Pastikan route ini ada di routes/web.php atau routes/api.php
Route::get('/attendance/full-history', [SiswaDashboardController::class, 'getFullHistory']);
Route::get('/attendance/history', [SiswaDashboardController::class, 'history']);

Route::get('/mentor/attendance', [MentorAttendanceController::class, 'index'])->name('mentor.attendance.index');

Route::get('/attendance', [MentorAttendanceController::class, 'index'])->name('mentor.attendance.index');
    
    // Rute untuk mengambil data presensi menggunakan AJAX
    Route::get('/attendance/data', [MentorAttendanceController::class, 'getAttendanceData'])->name('mentor.attendance.data');