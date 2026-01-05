<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penilaian;
use App\Models\SertifikatPKL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Announcement; // Model pengumuman yang benar
use App\Models\PdfDocument; // Pastikan ini diimpor
use Illuminate\Support\Facades\Storage; // Untuk mengelola penyimpanan file
use App\Models\ProfilePicture;
use Illuminate\Support\Facades\Validator; 
use App\Models\Task;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Login;





class SiswaDashboardController extends Controller
{

    public function profil()
    {
        try {
            $user = Auth::user();

            // Debug log untuk melihat data user
            Log::info('User data:', ['user_id' => $user->id, 'username' => $user->username, 'name' => $user->name]);
            
            // Coba cari berdasarkan created_id terlebih dahulu
            $siswa = SertifikatPKL::where('created_id', $user->id)->first();
            
            // Jika tidak ditemukan, coba cari berdasarkan username/nim_nis
            if (!$siswa) {
                $siswa = SertifikatPKL::where('nim_nis', $user->username)->first();
            }
            
            // Debug log untuk melihat data siswa
            Log::info('Siswa data after first/second attempt:', ['siswa' => $siswa ? $siswa->toArray() : 'not found']);
            
            if (!$siswa) {
                // Jika masih tidak ditemukan, coba cari dengan kondisi yang lebih fleksibel
                $siswa = SertifikatPKL::where(function($query) use ($user) {
                    $query->where('created_id', $user->id)
                               ->orWhere('nim_nis', $user->username)
                               ->orWhere('nama_lengkap', 'like', '%' . $user->name . '%');
                })->first();
                
                // Debug log untuk melihat data siswa setelah pencarian fleksibel
                Log::info('Siswa data after flexible attempt:', ['siswa' => $siswa ? $siswa->toArray() : 'still not found']);

                if (!$siswa) {
                    Log::warning('Siswa profile not found for user_id: ' . $user->id);
                    return redirect()->route('siswa.dashboard')
                        ->with('error', 'Data profil tidak ditemukan. Silakan hubungi administrator untuk menambahkan data Anda.');
                }
            }
            
            return view('siswa.profil', compact('siswa'));
            
        } catch (\Exception $e) {
            Log::error('Error in profil method:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Terjadi kesalahan saat memuat profil: ' . $e->getMessage());
        }
    }

    public function profilById($id)
    {
        try {
            $siswa = SertifikatPKL::findOrFail($id);
            
            // Pastikan siswa hanya bisa melihat profilnya sendiri
            // Atau jika dia adalah admin/mentor, boleh melihat profil siswa lain
            $user = Auth::user();
            if ($siswa->created_id !== $user->id && $user->role !== 'admin' && $user->role !== 'mentor') {
                abort(403, 'Anda tidak memiliki akses untuk melihat profil ini.');
            }

            return view('siswa.profil', compact('siswa'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('siswa.dashboard')
                           ->with('error', 'Profil tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Error in profilById method:', ['error' => $e->getMessage(), 'id' => $id]);
            return redirect()->route('siswa.dashboard')
                           ->with('error', 'Terjadi kesalahan saat memuat profil.');
        }
    }

    public function nilai()
    {
        try {
            $user = Auth::user();
            
            // Debug log
            Log::info('User trying to access nilai:', ['user_id' => $user->id, 'username' => $user->username]);
            
            // Cari data sertifikat siswa dengan cara yang sama seperti profil
            $sertifikat = SertifikatPKL::where('created_id', $user->id)->first();
            
            if (!$sertifikat) {
                $sertifikat = SertifikatPKL::where('nim_nis', $user->username)->first();
            }
            
            if (!$sertifikat) {
                $sertifikat = SertifikatPKL::where(function($query) use ($user) {
                    $query->where('created_id', $user->id)
                               ->orWhere('nim_nis', $user->username)
                               ->orWhere('nama_lengkap', 'like', '%' . $user->name . '%');
                })->first();
            }

            if (!$sertifikat) {
                Log::warning('Sertifikat not found for user_id: ' . $user->id);
                return redirect()->route('siswa.dashboard')
                    ->with('error', 'Data sertifikat tidak ditemukan. Silakan hubungi administrator.');
            }

            // Ambil data penilaian berdasarkan id_sertifikat
            $penilaians = Penilaian::where('id_sertifikat', $sertifikat->id_sertifikat)
                ->orderBy('aspek')
                ->get();
            
            // Debug log
            Log::info('Penilaian data:', [
                'sertifikat_id' => $sertifikat->id_sertifikat,
                'penilaian_count' => $penilaians->count()
            ]);

            return view('siswa.nilai', compact('sertifikat', 'penilaians'));
            
        } catch (\Exception $e) {
            Log::error('Error in nilai method:', [
                'error' => $e->getMessage(), 
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Terjadi kesalahan saat memuat nilai: ' . $e->getMessage());
        }
    }

    public function nilaiById($id)
    {
        try {
            $sertifikat = SertifikatPKL::findOrFail($id);
            
            // Pastikan siswa hanya bisa melihat nilainya sendiri
            $user = Auth::user();
            if ($sertifikat->created_id !== $user->id && $user->role !== 'admin' && $user->role !== 'mentor') {
                abort(403, 'Anda tidak memiliki akses untuk melihat nilai ini.');
            }

            // Ambil data penilaian
            $penilaians = Penilaian::where('id_sertifikat', $sertifikat->id_sertifikat)
                ->orderBy('aspek')
                ->get();

            return view('siswa.nilai', compact('sertifikat', 'penilaians'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('siswa.dashboard')
                           ->with('error', 'Data sertifikat tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Error in nilaiById method:', [
                'error' => $e->getMessage(), 
                'id' => $id,
                'user_id' => Auth::id()
            ]);
            return redirect()->route('siswa.dashboard')
                           ->with('error', 'Terjadi kesalahan saat memuat nilai.');
        }
    }

    // Dashboard method yang sudah diperbaiki untuk siswa
    public function dashboard()
    {
        try {
            $userId = Auth::id();
            
            // Cari data sertifikat siswa berdasarkan user yang login
            $sertifikatUtama = SertifikatPKL::where('created_id', $userId)->first();
            
            // Jika tidak ditemukan berdasarkan created_id, coba cari berdasarkan username
            if (!$sertifikatUtama) {
                $user = Auth::user();
                $sertifikatUtama = SertifikatPKL::where('nim_nis', $user->username)->first();
            }
            
            // Jika masih tidak ditemukan, coba pencarian fleksibel
            if (!$sertifikatUtama) {
                $user = Auth::user();
                $sertifikatUtama = SertifikatPKL::where(function($query) use ($user) {
                    $query->where('created_id', $user->id)
                               ->orWhere('nim_nis', $user->username)
                               ->orWhere('nama_lengkap', 'like', '%' . $user->name . '%');
                })->first();
            }

            // Jika masih tidak ditemukan, return view dengan data kosong
            if (!$sertifikatUtama) {
                Log::warning('Sertifikat not found for user_id: ' . $userId);
                // Ambil pengumuman meskipun sertifikat siswa tidak ditemukan
                $pengumumans = Announcement::where('published_at', '<=', Carbon::now())
                                         ->orderByDesc('published_at')
                                         ->limit(5) // Batasi 5 pengumuman terbaru
                                         ->get();
                return view('siswa.dashboard', [
                    'sertifikat' => null,
                    'siswaAktif' => 0,
                    'menungguMagang' => 0,
                    'sekolahCount' => 0,
                    'siswaLulus' => 0,
                    'data' => collect(),
                    'pengumumans' => $pengumumans // Tambahkan pengumuman ke data yang dikirim
                ]);
            }

            $commonCreatedId = $sertifikatUtama->created_id;

            // Ambil sertifikat terbaru untuk progress
            $sertifikat = SertifikatPKL::where('created_id', $commonCreatedId)
                ->orderByDesc('tgl_sertifikat')
                ->first();

            $today = Carbon::now()->format('Y-m-d');

            // Hitung statistik
            $siswaAktif = SertifikatPKL::where('sts_diambil', false)
                ->whereDate('tgl_mulai', '<=', $today)
                ->whereDate('tgl_selesai', '>=', $today)
                ->where('created_id', $commonCreatedId)
                ->count();

            $menungguMagang = SertifikatPKL::whereDate('tgl_mulai', '>', $today)
                ->where('created_id', $commonCreatedId)
                ->count();

            $sekolahCount = SertifikatPKL::where('created_id', $commonCreatedId)
                ->distinct()
                ->count('asal_sekolah');

            $siswaLulus = SertifikatPKL::where('created_id', $commonCreatedId)
                ->where('sts_diambil', true)
                ->whereDate('tgl_selesai', '<', $today)
                ->count();

            // Data untuk chart
            $data = SertifikatPKL::where('created_id', $commonCreatedId)
                ->select('bidang', DB::raw('count(*) as total'))
                ->where('sts_diambil', false)
                ->whereDate('tgl_mulai', '<=', $today)
                ->whereDate('tgl_selesai', '>=', $today)
                ->groupBy('bidang')
                ->get();

            // Hitung progress
            if ($sertifikat) {
                $mulai = Carbon::parse($sertifikat->tgl_mulai);
                $selesai = Carbon::parse($sertifikat->tgl_selesai);
                $hariIni = Carbon::now();

                $progress = 0;
                $status = '';

                if ($hariIni->lt($mulai)) {
                    $progress = 0;
                    $status = 'Belum dimulai';
                } elseif ($hariIni->gt($selesai)) {
                    $progress = 100;
                    $status = 'Selesai';
                } else {
                    $totalDurasi = $mulai->diffInDays($selesai);
                    $totalDurasi = $totalDurasi == 0 ? 1 : $totalDurasi;
                    $hariBerjalan = $mulai->diffInDays($hariIni);
                    $progress = ($hariBerjalan / $totalDurasi) * 100;
                    $status = 'Sedang berlangsung';
                }

                $sertifikat->progress = round($progress, 1);
                $sertifikat->status = $status;
                $sertifikat->sisa_hari = $hariIni->lt($selesai) ? $hariIni->diffInDays($selesai) : 0;
            }

            // Ambil pengumuman terbaru
            $pengumumans = Announcement::where('published_at', '<=', Carbon::now())
                                     ->orderByDesc('published_at')
                                     ->limit(5) // Batasi 5 pengumuman terbaru
                                     ->get();

            return view('siswa.dashboard', compact(
                'sertifikat', 'siswaAktif', 'menungguMagang',
                'sekolahCount', 'siswaLulus', 'data', 'pengumumans' // Tambahkan pengumuman di sini
            ));
            
        } catch (\Exception $e) {
            Log::error('Error in dashboard method:', [
                'error' => $e->getMessage(), 
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            // Ambil pengumuman meskipun terjadi error pada data sertifikat
            $pengumumans = Announcement::where('published_at', '<=', Carbon::now())
                                     ->orderByDesc('published_at')
                                     ->limit(5) // Batasi 5 pengumuman terbaru
                                     ->get();

            // Return view dengan data kosong jika terjadi error
            return view('siswa.dashboard', [
                'sertifikat' => null,
                'siswaAktif' => 0,
                'menungguMagang' => 0,
                'sekolahCount' => 0,
                'siswaLulus' => 0,
                'data' => collect(),
                'pengumumans' => $pengumumans // Tambahkan pengumuman ke data yang dikirim
            ]);
        }
    }
    public function uploadPhoto(Request $request)
{
    try {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
        
        // Cari data siswa berdasarkan user yang login
        $siswa = SertifikatPKL::where('created_id', $user->id)->first();
        
        if (!$siswa) {
            $siswa = SertifikatPKL::where('nim_nis', $user->username)->first();
        }
        
        if (!$siswa) {
            $siswa = SertifikatPKL::where(function($query) use ($user) {
                $query->where('created_id', $user->id)
                           ->orWhere('nim_nis', $user->username)
                           ->orWhere('nama_lengkap', 'like', '%' . $user->name . '%');
            })->first();
        }

        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
        }

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $fileName = 'profile_' . $siswa->id_sertifikat . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Simpan gambar ke folder 'public/profile_pictures'
            $path = $file->storeAs('profile_pictures', $fileName, 'public');

            // Hapus foto profil lama jika ada
            if ($siswa->foto_profil_url && Storage::disk('public')->exists($siswa->foto_profil_url)) {
                Storage::disk('public')->delete($siswa->foto_profil_url);
            }

            // Update path foto profil di database tabel sertifikat_pkl
            $siswa->foto_profil_url = $path;
            $siswa->save();

            Log::info('Profile picture updated successfully for siswa: ' . $siswa->id_sertifikat);

            return redirect()->back()->with('success', 'Foto profil berhasil diubah!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah foto profil.');
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()
            ->withErrors($e->validator)
            ->withInput()
            ->with('error', 'File tidak valid. Pastikan file adalah gambar dengan format JPEG, PNG, JPG, atau GIF dan ukuran maksimal 2MB.');
    } catch (\Exception $e) {
        Log::error('Error uploading profile picture: ' . $e->getMessage(), [
            'user_id' => Auth::id(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->back()->with('error', 'Terjadi kesalahan saat mengunggah foto profil: ' . $e->getMessage());
    }
}
public function getIndividualPdfs(Request $request)
{
    // 1. Mengaktifkan kembali dan menyesuaikan validasi data yang masuk.
    // Parameter yang diharapkan sekarang adalah 'id_sertifikat'
    $validator = Validator::make($request->all(), [
        'id_sertifikat' => 'required|exists:tbl_sertifikat_pkl,id_sertifikat', // Validasi id_sertifikat
    ]);

    // 2. Mengembalikan respons JSON dengan error jika validasi gagal.
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal. Parameter ID Sertifikat diperlukan dan harus valid.',
            'errors' => $validator->errors()
        ], 422); // 422 Unprocessable Entity
    }

    try {
        $idSertifikat = $request->id_sertifikat;

        // Mencari semua dokumen PDF yang terkait dengan id_sertifikat ini.
        // Ini akan mengambil PDF dengan type 'individual' (yang diunggah siswa)
        // dan 'mentor' (yang diunggah oleh mentor).
        $pdfDocuments = PdfDocument::where('id_sertifikat', $idSertifikat)
                                   ->where(function($query) {
                                       $query->where('type', 'individual')
                                             ->orWhere('type', 'mentor');
                                   })
                                   ->orderByDesc('uploaded_at') // Urutkan berdasarkan waktu upload terbaru
                                   ->get();

        // Jika tidak ada dokumen ditemukan
        if ($pdfDocuments->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada file PDF ditemukan untuk ID Sertifikat: ' . $idSertifikat
            ], 404); // 404 Not Found
        }

        // Memformat data untuk respons, termasuk URL publik
        $formattedPdfs = $pdfDocuments->map(function ($doc) {
            return [
                'id' => $doc->id,
                'id_sertifikat' => $doc->id_sertifikat,
                'nim_nis' => $doc->nim_nis, // Tetap sertakan nim_nis jika diperlukan di frontend
                'title' => $doc->title,
                'description' => $doc->description,
                'filename' => $doc->filename,
                'file_size' => $doc->file_size,
                'uploaded_at' => Carbon::parse($doc->uploaded_at)->format('d F Y H:i'), // Format tanggal lebih rapi
                'type' => $doc->type,
                'pdf_url' => Storage::url($doc->file_path), // URL publik untuk mengakses PDF
            ];
        });

        // Mengembalikan respons JSON dengan daftar PDF yang ditemukan
        return response()->json([
            'success' => true,
            'message' => 'Daftar file PDF untuk ID Sertifikat ' . $idSertifikat . ' berhasil diambil.',
            'data' => $formattedPdfs
        ], 200); // 200 OK

    } catch (\Exception $e) {
        Log::error('Gagal mengambil daftar PDF untuk ID Sertifikat: ' . $e->getMessage(), ['exception' => $e, 'id_sertifikat' => $request->id_sertifikat]);
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat mengambil file PDF: ' . $e->getMessage()
        ], 500); // 500 Internal Server Error
    }
}
public function destroy($id)
{
    try {
        $pdf = PdfDocument::find($id); // Ganti PdfDocument dengan nama model Anda

        if (!$pdf) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen PDF tidak ditemukan.'
            ], 404); // 404 Not Found
        }

        // --- Logika Otorisasi (Penting!) ---
        // Anda harus mengimplementasikan logika ini untuk keamanan.
        // Contoh: Hanya siswa dengan id_sertifikat yang cocok dengan dokumen yang bisa menghapus.
        // Misal jika Anda memiliki autentikasi dan model Siswa:
        // if (auth()->check() && $pdf->id_sertifikat !== auth()->user()->id_sertifikat_siswa_terkait) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Anda tidak memiliki izin untuk menghapus dokumen ini.'
        //     ], 403); // 403 Forbidden
        // }

        // Hapus file fisik PDF dari storage
        if (Storage::exists($pdf->file_path)) { // Asumsikan ada kolom 'file_path' di DB yang menyimpan path storage
            Storage::delete($pdf->file_path);
        }

        // Hapus entri dari database
        $pdf->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen PDF berhasil dihapus.'
        ]);

    } catch (\Exception $e) {
        Log::error('Gagal menghapus dokumen PDF: ' . $e->getMessage(), ['exception' => $e, 'pdf_id' => $id]);
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus dokumen: ' . $e->getMessage()
        ], 500); // 500 Internal Server Error
    }
}
public function getMessagesForStudent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_sertifikat' => 'required|exists:tbl_sertifikat_pkl,id_sertifikat',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed for getMessagesForStudent: ' . json_encode($validator->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal. ID Sertifikat diperlukan dan harus valid.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $idSertifikat = $request->id_sertifikat;

            // Ambil "pesan" dari tabel 'tasks' yang dialamatkan ke siswa ini
            // Anda mungkin perlu menambahkan kolom 'type' di tabel tasks untuk membedakan antara 'tugas' dan 'pesan'
            // Atau Anda bisa menggunakan kriteria lain (misal: task tanpa due_date spesifik, atau status tertentu)
            $messagesAsTasks = Task::where('sertifikat_pkl_id', $idSertifikat)
                                ->orderByDesc('created_at')
                                ->with(['assignedByUser']) // Mengambil relasi assignedByUser (yang merupakan sender)
                                ->get();

            $formattedMessages = $messagesAsTasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'subject' => $task->title, // Subject pesan adalah title tugas
                    'content' => $task->description, // Isi pesan adalah description tugas
                    'sender_id' => $task->assigned_by,
                    'sender_name' => $task->assignedByUser->username ?? 'Sistem', // Ambil username dari assignedByUser
                    'created_at' => $task->created_at,
                    'read_at' => $task->read_at, // Tambahkan ini agar status dibaca bisa dikembalikan
                    'type' => $task->status, // Anda bisa menggunakan status tugas sebagai 'type' pesan jika relevan
                                              // atau tambahkan kolom 'type' di tabel tasks
                ];
            });

            if ($formattedMessages->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tidak ada pesan ditemukan untuk siswa ini.',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil diambil.',
                'data' => $formattedMessages
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching messages for student: ' . $e->getMessage(), ['exception' => $e, 'id_sertifikat' => $request->id_sertifikat]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil pesan: ' . $e->getMessage()
            ], 500);
        }
    }
    public function markTaskAsRead(Request $request, $task_id)
{
    try {
        $task = Task::findOrFail($task_id);

        // Opsional: Anda bisa menambahkan otorisasi di sini
        // Misalnya, hanya siswa penerima yang bisa menandai tugas sebagai dibaca
        // if ($task->sertifikat_pkl_id != Auth::user()->id_sertifikat) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Anda tidak diizinkan menandai pesan ini.'
        //     ], 403); // Forbidden
        // }

        if (is_null($task->read_at)) {
            $task->read_at = now(); // Set timestamp saat ini
            $task->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil ditandai sebagai dibaca.'
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        Log::error('Task not found for mark as read: ' . $task_id);
        return response()->json([
            'success' => false,
            'message' => 'Pesan tidak ditemukan.'
        ], 404);
    } catch (\Exception $e) {
        Log::error('Error marking task as read: ' . $e->getMessage(), ['exception' => $e, 'task_id' => $task_id]);
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat menandai pesan sebagai dibaca: ' . $e->getMessage()
        ], 500);
    }
}
public function index()
    {
        $user = Auth::user(); // Gunakan Auth::user() untuk mendapatkan objek pengguna lengkap

        if (!$user) {
            return redirect('/login'); // Atau rute login yang sesuai jika pengguna belum login
        }

        $userId = $user->id; // Menggunakan ID pengguna dari objek Auth::user()

        // --- Logic Statistik Sertifikat (Fitur Asli) ---
        $sertifikat = SertifikatPKL::where('created_id', $userId)
            ->orderByDesc('tgl_sertifikat')
            ->first();

        $today = Carbon::now()->format('Y-m-d');

        $siswaAktif = SertifikatPKL::where('created_id', $userId)
            ->where('sts_diambil', false)
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_selesai', '>=', $today)
            ->count();

        $menungguMagang = SertifikatPKL::where('created_id', $userId)
            ->whereDate('tgl_mulai', '>', $today)->count();

        $sekolahCount = SertifikatPKL::where('created_id', $userId)
            ->distinct()->count('asal_sekolah');

        $siswaLulus = SertifikatPKL::where('created_id', $userId)
            ->where('sts_diambil', true)
            ->whereDate('tgl_selesai', '<', $today)
            ->count();

        $data = SertifikatPKL::select('bidang', DB::raw('count(*) as total'))
            ->where('created_id', $userId)
            ->where('sts_diambil', false)
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_selesai', '>=', $today)
            ->groupBy('bidang')
            ->get();

        if ($sertifikat) {
            $mulai = Carbon::parse($sertifikat->tgl_mulai);
            $selesai = Carbon::parse($sertifikat->tgl_selesai);
            $hariIni = Carbon::now();

            if ($hariIni->lt($mulai)) {
                $progress = 0;
                $status = 'Belum dimulai';
            } elseif ($hariIni->gt($selesai)) {
                $progress = 100;
                $status = 'Selesai';
            } else {
                $total = $mulai->diffInDays($selesai) ?: 1;
                $berjalan = $mulai->diffInDays($hariIni);
                $progress = ($berjalan / $total) * 100;
                $status = 'Sedang berlangsung';
            }

            $sertifikat->progress = round($progress, 1);
            $sertifikat->status = $status;
            $sertifikat->sisa_hari = $hariIni->lt($selesai) ? $hariIni->diffInDays($selesai) : 0;
        }
        // --- Akhir Logic Statistik Sertifikat ---


        // --- Logic Presensi (Integrasi dari AttendanceController/SiswaDashboardController sebelumnya) ---
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $monthlySummary = $this->getMonthlySummaryData($userId, $currentMonth, $currentYear);
        $todayAttendance = $this->getTodayStatusData($userId);
        $recentHistory = $this->getRecentHistoryData($userId);

        // Ambil id_sertifikat dari user yang login (pastikan kolom ini ada di model User Anda)
        $idSertifikat = $user->id_sertifikat ?? 'N/A';
        // --- Akhir Logic Presensi ---

        // Menggabungkan semua variabel untuk dikirim ke view
        return view('dashboard.index', compact(
            'sertifikat', 'siswaAktif', 'menungguMagang',
            'sekolahCount', 'siswaLulus', 'data',
            'monthlySummary', 'todayAttendance', 'recentHistory',
            'currentMonth', 'currentYear', 'idSertifikat'
        ));
    }

    /**
     * Menyimpan data presensi siswa via AJAX.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
    */



    ////////////////////////////////////////////////////////////////////////////
     /**
     * Simpan presensi hari ini (API).  absen masuk
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $login = Login::where('username', $user->username)->first();


        // Pastikan mahasiswa punya id_sertifikat
        if (!$login || !$login->id_sertifikat) {
            return response()->json([
                'success' => false,
                'message' => 'Data sertifikat belum tersedia. Hubungi mentor.'
            ], 400);
        }

        $idSertifikat = $login->id_sertifikat;

        $today = Carbon::today()->toDateString();

        // Cek apakah sudah presensi hari ini
        $existing = Attendance::where('id_sertifikat', $idSertifikat)
            ->where('date', $today)
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Anda sudah melakukan presensi hari ini.'], 409);
        }

        // Validasi input
        $request->validate([
            'status'   => 'required|in:Hadir,Izin,Alpha',
            'location' => 'nullable|string|max:255',
            'notes'    => 'nullable|string',
        ]);

        try {
            $attendance = Attendance::create([
                'id_sertifikat' => $idSertifikat,
                'date'          => $today,
                'status'        => $request->status,
                'location'      => $request->location,
                'notes'         => $request->notes,
                'time'          => Carbon::now()->format('H:i:s'),
            ]);

            return response()->json([
                'success'       => true,
                'message'       => 'Presensi berhasil dicatat!',
                'todayStatus'   => $this->getTodayStatusData($idSertifikat),
                'recentHistory' => $this->getRecentHistoryData($idSertifikat),
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal mencatat presensi: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => 'Gagal mencatat presensi'], 500);
        }
    }

    /**
     * Ringkasan bulanan.
     */
    public function getMonthlySummary(Request $request)
    {
        $user = Auth::user();
        $login = Login::where('username', $user->username)->first();

        if (!$login || !$login->id_sertifikat) {
            return response()->json([
                'success' => false,
                'message' => 'Data sertifikat tidak ditemukan.'
            ], 400);
        }

            $idSertifikat = $login->id_sertifikat;

        $month = (int) $request->input('month', Carbon::now()->month);
        $year  = (int) $request->input('year', Carbon::now()->year);

        return response()->json($this->getMonthlySummaryData($idSertifikat, $month, $year));
    }

    /**
     * Status presensi hari ini.
     */
    public function getTodayStatus(Request $request)
    {
        $user = Auth::user();
        $login = Login::where('username', $user->username)->first();

        if (!$login || !$login->id_sertifikat) {
            return response()->json([
                'success' => false,
                'message' => 'Data sertifikat tidak ditemukan.'
            ], 400);
        }

            $idSertifikat = $login->id_sertifikat;
        // if (!$user) {
        //     return response()->json(['status' => 'Unknown', 'message' => 'User not authenticated'], 401);
        // }

        return response()->json($this->getTodayStatusData($idSertifikat));
    }

    /**
     * Riwayat 5 hari terakhir.
     */
    public function getRecentHistory(Request $request)
    {
        $user = Auth::user();
        $login = Login::where('username', $user->username)->first();

        if (!$login || !$login->id_sertifikat) {
            return response()->json([
                'success' => false,
                'message' => 'Data sertifikat tidak ditemukan.'
            ], 400);
        }

            $idSertifikat = $login->id_sertifikat;
        // if (!$user) {
        //     return response()->json([], 401);
        // }

        return response()->json($this->getRecentHistoryData($idSertifikat));
    }



    ///////////////////////////////////////////////////////////////////////////////////
    // ini untuk izin

    public function izin(Request $request)
{
    $user = Auth::user();
    $login = Login::where('username', $user->username)->first();

        if (!$login || !$login->id_sertifikat) {
            return response()->json([
                'success' => false,
                'message' => 'Data sertifikat tidak ditemukan.'
            ], 400);
        }

            $idSertifikat = $login->id_sertifikat;
    
           
    $today = Carbon::today()->toDateString();

    // Cek apakah sudah ada absensi hari ini
    $existing = Attendance::where('id_sertifikat', $idSertifikat)
                            ->where('date', $today)
                            ->first();

    if ($existing) {
        return response()->json([
            'success' => false,
            'message' => 'Presensi hari ini sudah tercatat.'
        ], 409);
    }

    $attendance = Attendance::create([
        'id_sertifikat' => $idSertifikat,
        'date' => $today,
        'status' => 'Izin',
        'notes' => $request->notes,
        'time' => Carbon::now()->format('H:i:s'),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Izin berhasil dicatat!',
        'data' => $attendance
    ]);
}

    /////////////////////////////////////////////////////////////////////////////
    /**
     * Riwayat penuh (semua presensi user).
     */
    public function getFullHistory(Request $request)
    {
        $user = Auth::user();
        $login = Login::where('username', $user->username)->first();

        if (!$login || !$login->id_sertifikat) {
            return response()->json([
                'success' => false,
                'message' => 'Data sertifikat tidak ditemukan.'
            ], 400);
        }

            $idSertifikat = $login->id_sertifikat;

        $attendances = Attendance::where('id_sertifikat', $idSertifikat)
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($attendance) {
                return [
                    'tanggal'   => Carbon::parse($attendance->date)->isoFormat('D MMMM YYYY'),
                    'status'    => $attendance->status ?? 'Tidak diketahui',
                    'keterangan'=> $attendance->notes ?? '-',
                    'time'      => $attendance->time ?? Carbon::parse($attendance->created_at)->format('H:i'),
                    // 'time'      => $attendance->time ?? null,
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $attendances,
            'count'   => $attendances->count(),
        ]);
    }

    ///////////////////////////////////////////////////////////////////////////////////
    /* =======================
     * HELPER FUNCTIONS
     * ======================= */
    private function getMonthlySummaryData(string $idSertifikat, int $month, int $year): array
    {
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $attendances = Attendance::where('id_sertifikat', $idSertifikat)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $totalDaysInMonth = $endDate->day;

        $presentCount    = $attendances->where('status', 'Hadir')->count();
        $absentCount     = $attendances->where('status', 'Alpha')->count();
        $permissionCount = $attendances->where('status', 'Izin')->count();

        return [
            'totalDays'            => $totalDaysInMonth,
            'presentDays'          => $presentCount,
            'absentDays'           => $absentCount,
            'permissionDays'       => $permissionCount,
            'presentPercentage'    => $totalDaysInMonth ? round(($presentCount / $totalDaysInMonth) * 100) : 0,
            'absentPercentage'     => $totalDaysInMonth ? round(($absentCount / $totalDaysInMonth) * 100) : 0,
            'permissionPercentage' => $totalDaysInMonth ? round(($permissionCount / $totalDaysInMonth) * 100) : 0,
        ];
    }

    private function getTodayStatusData(string $idSertifikat): array
    {
        $today = Carbon::today()->toDateString();
        $attendance = Attendance::where('id_sertifikat', $idSertifikat)
            ->where('date', $today)
            ->first();

        if ($attendance) {
            $status   = $attendance->status;
            $time     = $attendance->time ?? Carbon::parse($attendance->created_at)->format('H:i');
            $location = $attendance->location ?? '-';
            $notes    = $attendance->notes ?? '-';

            $message = "Anda sudah presensi $status pada pukul $time di $location." . ($notes ? " Catatan: $notes" : "");

            return ['status' => $status, 'message' => $message];
        }

        return ['status' => 'Belum Presensi', 'message' => 'Anda belum melakukan presensi hari ini.'];
    }

    private function getRecentHistoryData(string $idSertifikat)
{
    return Attendance::where('id_sertifikat', $idSertifikat)
                     ->orderBy('date', 'desc')
                     ->limit(5)
                     ->get()
                     ->map(function ($attendance) {
                         return [
                             'tanggal'   => Carbon::parse($attendance->date)->isoFormat('D MMMM YYYY'),
                             'status'    => $attendance->status ?? '-',
                             'lokasi'     => $attendance->location ?? '-',
                             'keterangan'=> $attendance->notes ?? '-',
                             'waktu'     => $attendance->time ?? Carbon::parse($attendance->created_at)->format('H:i'),
                         ];
                     });
}
}
