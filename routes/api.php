 <?php

use App\Http\Controllers\SertifikatController;
// use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\IzinController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// NO 02 Test
Route::get('/test', function () {
    return response()->json([
        'message' => 'Api is working'
    ], 200);
});

// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// logout

// profile mahasiswa
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [SertifikatController::class, 'getProfile']);
    Route::put('/profile/update', [SertifikatController::class, 'updateProfile']); 
    Route::post('/logout', [AuthController::class, 'logout']);

});


// absensi
Route::middleware('auth:sanctum')->group(function () {
     Route::post('/attendance', [SiswaDashboardController::class, 'store']);// Presensi harian (Hadir / Alpha)
     Route::post('/attendance/izin', [SiswaDashboardController::class, 'izin']);// Presensi izin
     Route::get('/attendance/summary', [SiswaDashboardController::class, 'getMonthlySummary']);// Ringkasan bulanan
     Route::get('/attendance/today', [SiswaDashboardController::class, 'getTodayStatus']);    // Status presensi hari ini
     Route::get('/attendance/recent', [SiswaDashboardController::class, 'getRecentHistory']);    // Riwayat 5 hari terakhir
     Route::get('/attendance/history', [SiswaDashboardController::class, 'getFullHistory']);    // Riwayat penuh / semua presensi mahasiswa
});



// routes/api.php  perizinan
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/izin', [IzinController::class, 'index']);
    Route::post('/izin', [IzinController::class, 'store']);
    Route::put('/izin/{id}', [IzinController::class, 'update']);
});

Route::apiResource('announcements', AnnouncementController::class);
