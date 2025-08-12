<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Announcement;
use App\Models\SertifikatPKL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use App\Models\Task;


class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil sertifikat siswa
        $sertifikat = SertifikatPKL::where('created_id', $userId)
            ->orderByDesc('tgl_sertifikat')
            ->first();

        // Statistik umum dengan format tanggal yang konsisten
        $today = Carbon::now()->format('Y-m-d');
        
        // Perbaikan query siswa aktif - ubah dari 0 ke false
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

        // Statistik bidang dengan query yang diperbaiki - ubah dari false ke false (sudah benar)
        $data = SertifikatPKL::select('bidang', DB::raw('count(*) as total'))
            ->where('created_id', $userId)
            ->where('sts_diambil', false)
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_selesai', '>=', $today)
            ->groupBy('bidang')
            ->get();

        // Hitung progress jika siswa punya sertifikat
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

        return view('dashboard.index', compact(
            'sertifikat', 'siswaAktif', 'menungguMagang',
            'sekolahCount', 'siswaLulus', 'data'
        ));
        
    }

    public function siswaAktif(Request $request)
    {
        $userId = Auth::id();

        $search = $request->input('search');
        $today = Carbon::now()->format('Y-m-d');

        // Ubah dari 0 ke false
        $query = SertifikatPKL::where('sts_diambil', false)
            ->where('created_id', $userId)
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_selesai', '>=', $today);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                ->orWhere('asal_sekolah', 'like', "%$search%")
                ->orWhere('bidang', 'like', "%$search%");
            });
        }

        $siswaAktif = $query->paginate(10);
        
        return view('dashboard.siswaaktif', compact('siswaAktif'));
    }

    public function menungguMagang(Request $request)
    {
        $userId = Auth::id();

        $search = $request->input('search');
        $today = Carbon::now()->format('Y-m-d');
        
        $query = SertifikatPKL::where('created_id', $userId)
            ->whereDate('tgl_mulai', '>', $today);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                  ->orWhere('asal_sekolah', 'like', "%$search%")
                  ->orWhere('bidang', 'like', "%$search%");
            });
        }

        $siswaMenunggu = $query->paginate(10);

        return view('dashboard.menunggumagang', compact('siswaMenunggu'));
    }

    public function sekolah(Request $request)
    {
        $userId = Auth::id();

        $search = $request->input('search');
        $query = SertifikatPKL::where('created_id', $userId)
            ->select('asal_sekolah', DB::raw('count(id_sertifikat) as jumlah_siswa'))
            ->groupBy('asal_sekolah');

        if ($search) {
            $query->where('asal_sekolah', 'like', "%$search%");
            $sekolah = $query->first();

            if ($sekolah) {
                $sekolah->siswa = SertifikatPKL::where('asal_sekolah', $sekolah->asal_sekolah)
                    ->select('id_sertifikat', 'nama_lengkap', 'nim_nis', 'bidang', 'tgl_mulai', 'tgl_selesai')
                    ->orderBy('nama_lengkap')
                    ->get();
            }

            return view('dashboard.sekolah', compact('sekolah'));
        }

        $sekolahList = $query->paginate(10);

        foreach ($sekolahList as $sekolah) {
            $sekolah->siswa = SertifikatPKL::where('asal_sekolah', $sekolah->asal_sekolah)
                ->select('id_sertifikat', 'nama_lengkap', 'nim_nis', 'bidang', 'tgl_mulai', 'tgl_selesai')
                ->orderBy('nama_lengkap')
                ->get();
        }

        return view('dashboard.sekolah', compact('sekolahList'));
    }

    public function siswaLulus(Request $request)
    {
        $userId = Auth::id();

        $search = $request->input('search');
        $today = Carbon::now()->format('Y-m-d');
        
        $query = SertifikatPKL::where('created_id', $userId)
            ->where('sts_diambil', true)
            ->whereDate('tgl_selesai', '<', $today);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                  ->orWhere('asal_sekolah', 'like', "%$search%")
                  ->orWhere('bidang', 'like', "%$search%");
            });
        }

        $siswaLulus = $query->paginate(10);

        return view('dashboard.siswalulus', compact('siswaLulus'));
    }

    public function statistikMagang(Request $request)
    {
        $userId = Auth::id();

        $search = $request->input('search');
        $today = Carbon::now()->format('Y-m-d');
        
        $query = SertifikatPKL::where('created_id', $userId)
            ->select('bidang', DB::raw('count(*) as total'))
            ->where('sts_diambil', false)
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_selesai', '>=', $today)
            ->groupBy('bidang');

        if ($search) {
            $query->where('bidang', 'like', "%$search%");
        }

        $data = $query->paginate(10);

        foreach ($data as $bidang) {
            $bidang->siswa = SertifikatPKL::where('bidang', $bidang->bidang)
                ->where('sts_diambil', false)
                ->whereDate('tgl_mulai', '<=', $today)
                ->whereDate('tgl_selesai', '>=', $today)
                ->select('id_sertifikat', 'nama_lengkap', 'nim_nis', 'bidang', 'tgl_mulai', 'tgl_selesai')
                ->orderBy('nama_lengkap')
                ->get();
        }

        return view('dashboard.statistik', compact('data'));
    }

    public function full()
    {
        return view('dashboard.calendar.full');
    }

    // Fungsi untuk menampilkan halaman pengumuman
    public function pengumuman()
    {
        $userId = Auth::id();
        
        // Ambil semua pengumuman berdasarkan user yang sedang login
        $announcements = Announcement::where('created_by', $userId) 
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.pengumuman', compact('announcements'));
    }

    // Fungsi untuk mengambil data pengumuman via AJAX
    public function getAnnouncements()
    {
        $userId = Auth::id();
        
        try {
            $announcements = Announcement::where('created_by', $userId)
                ->orderByDesc('created_at')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pengumuman.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Fungsi untuk menyimpan pengumuman (sudah ada, diperbaiki sedikit)
    public function simpanpengumuman(Request $request)
    {
        try {
            // Validasi input data
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'type' => 'required|string|max:50',
                'content' => 'required|string',
                'published_at' => 'nullable|date',
            ]);

            // Ambil ID user dari Auth
            $userId = Auth::id();
            if ($userId) {
                $validatedData['created_by'] = $userId;
            }

            // Set published_at jika tidak ada
            if (!isset($validatedData['published_at'])) {
                $validatedData['published_at'] = Carbon::now()->format('Y-m-d');
            }

            // Buat record pengumuman baru
            $announcement = Announcement::create($validatedData);

            // Berikan respons sukses ke client
            return response()->json([
                'success' => true,
                'respon' => 200,
                'message' => 'Pengumuman berhasil disimpan!',
                'data' => $announcement
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tangani error validasi
            return response()->json([
                'success' => false,
                'respon' => 422,
                'message' => 'Data input tidak valid.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            // Tangani error umum lainnya
            \Log::error('Gagal menyimpan pengumuman: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'respon' => 500,
                'message' => 'Terjadi kesalahan pada server saat menyimpan pengumuman.',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }

    // Fungsi untuk mengupdate pengumuman
    public function updatepengumuman(Request $request, $id)
    {
        try {
            $userId = Auth::id();
            
            // Validasi input data
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'type' => 'required|string|max:50',
                'content' => 'required|string',
                'published_at' => 'nullable|date',
            ]);

            // Cari pengumuman berdasarkan ID dan user
            $announcement = Announcement::where('id', $id)
                ->where('created_by', $userId)
                ->first();

            if (!$announcement) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengumuman tidak ditemukan atau Anda tidak memiliki akses.'
                ], 404);
            }

            // Update data pengumuman
            $announcement->update($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil diperbarui!',
                'data' => $announcement
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data input tidak valid.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            \Log::error('Gagal mengupdate pengumuman: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server saat mengupdate pengumuman.',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }

    // Fungsi untuk menghapus pengumuman
    public function deletepengumuman($id)
    {
        try {
            $userId = Auth::id();
            
            // Cari pengumuman berdasarkan ID dan user
            $announcement = Announcement::where('id', $id)
                ->where('created_by', $userId)
                ->first();

            if (!$announcement) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengumuman tidak ditemukan atau Anda tidak memiliki akses.'
                ], 404);
            }

            // Hapus pengumuman
            $announcement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil dihapus!'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Gagal menghapus pengumuman: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server saat menghapus pengumuman.',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }
    public function getInternshipStudentsByDate(Request $request)
    {
        // 1. Validasi tanggal yang masuk
        $validator = Validator::make($request->all(), [
            'date' => 'required|date_format:Y-m-d',
            'search' => 'nullable|string|max:255', // Tambahkan validasi untuk parameter pencarian
        ]);

        // 2. Mengembalikan respons JSON dengan error jika validasi gagal.
        if ($validator->fails()) {
            \Log::error('Validasi gagal untuk getInternshipStudentsByDate: ' . json_encode($validator->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal. Format tanggal tidak valid atau parameter tidak lengkap.',
                'errors' => $validator->errors()
            ], 422); // 422 Unprocessable Entity
        }

        try {
            $selectedDate = Carbon::parse($request->date)->toDateString(); // Konversi tanggal ke format 'Y-m-d'
            $searchQuery = $request->search; // Ambil query pencarian

            // Mencari siswa aktif yang tanggal mulai dan tanggal selesainya mencakup tanggal yang dipilih.
            $students = SertifikatPKL::where('tgl_mulai', '<=', $selectedDate)
                                      ->where('tgl_selesai', '>=', $selectedDate)
                                      ->aktif() // Hanya ambil siswa yang aktif (belum diambil dan tgl_selesai >= now())
                                      ->when($searchQuery, function ($query, $search) {
                                          // Terapkan scope pencarian jika ada query pencarian
                                          return $query->search($search);
                                      })
                                      ->orderBy('nama_lengkap') // Urutkan berdasarkan nama untuk tampilan
                                      ->get();

            // Memformat data untuk respons
            $formattedStudents = $students->map(function ($student) {
                return [
                    'id_sertifikat' => $student->id_sertifikat,
                    'nama_lengkap' => $student->nama_lengkap,
                    'nim_nis' => $student->nim_nis,
                    'asal_sekolah' => $student->asal_sekolah,
                    'jurusan' => $student->jurusan,
                    'bidang' => $student->bidang,
                    'tgl_mulai' => $student->tgl_mulai->format('Y-m-d'), // Pastikan format Y-m-d
                    'tgl_selesai' => $student->tgl_selesai->format('Y-m-d'), // Pastikan format Y-m-d
                    'status_magang' => $student->status, // Menggunakan accessor 'status' dari model
                ];
            });

            if ($formattedStudents->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tidak ada siswa magang aktif ditemukan pada tanggal ' . Carbon::parse($selectedDate)->translatedFormat('d F Y') . '.',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Daftar siswa magang aktif untuk tanggal ' . Carbon::parse($selectedDate)->translatedFormat('d F Y') . ' berhasil diambil.',
                'data' => $formattedStudents
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Gagal mengambil daftar siswa magang aktif: ' . $e->getMessage(), ['exception' => $e, 'request_date' => $request->date, 'search_query' => $request->search]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data siswa magang aktif: ' . $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    /**
     * Mengirim pesan tugas ke siswa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function assignTask(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sertifikat_pkl_id' => 'required|exists:tbl_sertifikat_pkl,id_sertifikat',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date_format:Y-m-d',
            'status' => 'nullable|string|in:pending,completed,in progress',
        ]);

        if ($validator->fails()) {
            Log::error('Validasi gagal saat menetapkan tugas: ' . json_encode($validator->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $assignedBy = Auth::check() ? Auth::id() : null; // ID pengguna yang sedang login

            Task::create([
                'sertifikat_pkl_id' => $request->sertifikat_pkl_id,
                'assigned_by' => $assignedBy,
                'title' => $request->title,
                'description' => $request->description,
                'due_date' => $request->due_date,
                'status' => $request->status ?? 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil ditetapkan!'
            ], 201); // 201 Created

        } catch (\Exception $e) {
            Log::error('Gagal menetapkan tugas: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
                'assigned_by_attempted' => $assignedBy
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menetapkan tugas: ' . $e->getMessage() . '. Pastikan pemberi tugas valid.'
            ], 500);
        }
}
}