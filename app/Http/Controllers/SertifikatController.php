<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\User;
use App\Models\Login;
use Illuminate\Http\Request;
use App\Models\SertifikatPKL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage; // Pastikan ini diimpor jika belum ada
use App\Models\Attendance;
use Barryvdh\DomPDF\Facade\Pdf;

class SertifikatController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        // Mendapatkan sertifikat terbaru yang dibuat oleh mentor yang sedang login
        $sertifikat = SertifikatPKL::where('created_id', $userId)
            ->where('created_id', Auth::id()) // Ini redundan jika created_id sudah $userId
            ->orderBy('tgl_sertifikat', 'desc') 
            ->first();

        // Menghitung jumlah siswa aktif (belum diambil sertifikat dan tanggal selesai belum lewat)
        $siswaAktif = SertifikatPKL::where('created_id', $userId)
            ->where('sts_diambil', 0) 
            ->where('tgl_selesai', '>=', now())
            ->count();

        // Menghitung jumlah siswa yang menunggu magang (tanggal mulai di masa depan)
        $menungguMagang = SertifikatPKL::where('created_id', $userId)
            ->where('tgl_mulai', '>', now())->count();

        // Menghitung jumlah sekolah yang unik
        $sekolahCount = SertifikatPKL::where('created_id', $userId)
            ->distinct('asal_sekolah')->count('asal_sekolah');

        // Menghitung jumlah siswa lulus (sertifikat sudah diambil dan tanggal selesai sudah lewat)
        $siswaLulus = SertifikatPKL::where('created_id', $userId)
            ->where('sts_diambil', 1) 
            ->where('tgl_selesai', '<', now())
            ->count();

        // Ambil data statistik bidang magang untuk chart di dashboard mentor
        $data = SertifikatPKL::where('created_id', $userId)
            ->select('bidang', DB::raw('count(*) as total'))
            ->where('sts_diambil', 0) 
            ->where('tgl_selesai', '>=', now())
            ->groupBy('bidang')
            ->get();

        return view('mentor.dashboard', compact('sertifikat', 'siswaAktif', 'menungguMagang', 'sekolahCount', 'siswaLulus', 'data'));
    }

    public function index(Request $request)
    {
        $role = Auth::user()->role;

        if ($role == 'siswa') {
            $user = Auth::user();
            $sertifikats = SertifikatPKL::where('nim_nis', $user->username)
                ->when($request->has('search') && $request->search != '', function ($query) use ($request) {
                    $query->where('nama_lengkap', 'LIKE', '%' . $request->search . '%');
                })
                ->orderBy('tgl_sertifikat', 'desc')
                ->paginate(10); 

            return view('siswa.dashboard', compact('sertifikats'));
        } elseif ($role == 'mentor') {
            // Debug: cek total data
            $totalData = SertifikatPKL::count(); 
            Log::info('Total semua data: ' . $totalData);
            
            // Query utama untuk mentor
            $query = SertifikatPKL::query();
            
            // Filter pencarian
            if ($request->has('search') && $request->search != '') {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('nama_lengkap', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('asal_sekolah', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('bidang', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('nim_nis', 'LIKE', '%' . $searchTerm . '%');
                });
            }

            // Hapus atau komentari baris ini untuk menampilkan SEMUA siswa bagi mentor
            // $query->where('created_id', Auth::id()); 
            
            $sertifikats = $query->orderBy('id_sertifikat', 'asc')
                                 ->paginate(10); 
                
            // Debug: cek hasil query
            Log::info('Data setelah filter: ' . $sertifikats->total());
            Log::info('Search term: ' . $request->search);
            
            return view('mentor.index', compact('sertifikats'));
        }
        
        return abort(403, 'Unauthorized action.');
    }

    public function create()
    {
        return view('mentor.create');
    }

    public function store(Request $request)
{
    try {
        $validatedData = $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'asal_sekolah' => 'required|string|max:50',
            'nim_nis' => 'required|string|max:20|unique:tbl_sertifikat_pkl,nim_nis',
            'tempat_lahir' => 'required|string|max:50',
            'tgl_lahir' => 'required|date',
            'jurusan' => 'required|string|max:100',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'tgl_sertifikat' => 'required|date|after_or_equal:tgl_selesai',
            'nm_pembimbing' => 'required|string|max:50',
            'nik_pembimbing' => 'required|string|max:25',
            'bidang' => 'required|string|max:50',
            'jabatan_pembimbing' => 'required|string|max:50',
            'no_sertifikat' => 'required|string|max:50|unique:tbl_sertifikat_pkl,no_sertifikat',
            'nm_kadis' => 'required|string|max:50',
            'nip_kadis' => 'required|string|max:25',
            'aprove_pembimbing' => 'required|integer|in:0,1',
            'approve_kadis' => 'required|integer|in:0,1',
            'sts_diambil' => 'required|integer|in:0,1',
        ]);

        $validatedData['created_id'] = Auth::id();

        // 1️⃣ Simpan sertifikat dulu
        $sertifikat = SertifikatPKL::create($validatedData);

        // 2️⃣ Cek apakah user dengan nim_nis sudah ada
        $user = User::where('username', $request->nim_nis)->first();

        if (!$user) {
            // 3️⃣ Kalau belum ada → buat user baru
            $user = User::create([
                'username' => $request->nim_nis,
                'pass'     => Hash::make('123456'), // default password
                'role'     => 'siswa',
            ]);
        }

            return redirect()->route('mentor.index')
                            ->with('success', 'Sertifikat berhasil ditambahkan dan user dibuat.');
        } catch (\Exception $e) {
            Log::error('Error storing sertifikat: ' . $e->getMessage());
            return redirect()->back()
                            ->with('error', 'Terjadi kesalahan saat menyimpan data.')
                            ->withInput();
        }
}

    public function show(SertifikatPKL $sertifikat)
    {
        return view('mentor.show', compact('sertifikat'));
    }

    public function edit(SertifikatPKL $sertifikat)
    {
        return view('mentor.edit', compact('sertifikat'));
    }

    public function update(Request $request, SertifikatPKL $sertifikat)
    {
        try {
            $validatedData = $request->validate([
                'nama_lengkap' => 'required|string|max:50',
                'asal_sekolah' => 'required|string|max:50',
                'nim_nis' => 'required|string|max:20|unique:tbl_sertifikat_pkl,nim_nis,' . $sertifikat->id_sertifikat . ',id_sertifikat',
                'tempat_lahir' => 'required|string|max:50',
                'tgl_lahir' => 'required|date',
                'jurusan' => 'required|string|max:100',
                'tgl_mulai' => 'required|date',
                'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
                'tgl_sertifikat' => 'required|date|after_or_equal:tgl_selesai',
                'nm_pembimbing' => 'required|string|max:50',
                'nik_pembimbing' => 'required|string|max:25',
                'bidang' => 'required|string|max:50',
                'jabatan_pembimbing' => 'required|string|max:50',
                'no_sertifikat' => 'required|string|max:50|unique:tbl_sertifikat_pkl,no_sertifikat,' . $sertifikat->id_sertifikat . ',id_sertifikat',
                'nm_kadis' => 'required|string|max:50',
                'nip_kadis' => 'required|string|max:25',
                'aprove_pembimbing' => 'required|integer|in:0,1',
                'approve_kadis' => 'required|integer|in:0,1',
                'sts_diambil' => 'required|integer|in:0,1',
            ]);

            $sertifikat->update($validatedData);

            return redirect()->route('mentor.index')->with('success', 'Sertifikat berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating sertifikat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui data.')->withInput();
        }
    }

    public function destroy(SertifikatPKL $sertifikat)
    {
        try {
            $sertifikat->delete();

            return redirect()->route('mentor.index')->with('success', 'Sertifikat berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting sertifikat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    public function cetak(SertifikatPKL $sertifikat)
    {
        return view('mentor.cetak', compact('sertifikat'));
    }

    public function cetakPDF(SertifikatPKL $sertifikat)
    {
        try {
            $htmlContent = view('mentor.cetak', compact('sertifikat'))->render();

            $pdf = app('dompdf.wrapper')->loadHTML($htmlContent);
            $pdf->setPaper('A4', 'landscape')->setOptions([
                'margin' => 0,
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true
            ]);

            $fileName = 'sertifikat_' . $sertifikat->nim_nis . '_' . date('Y-m-d') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat PDF.');
        }
    }

    public function cetakView(SertifikatPKL $sertifikat)
    {
        $penilaians = Penilaian::where('id_sertifikat', $sertifikat->id_sertifikat)->get();
        return view('sertifikat.cetak_gabunganview', compact('sertifikat', 'penilaians'));
    }

    public function cetakGabungan(SertifikatPKL $sertifikat)
    {
        $penilaians = Penilaian::where('id_sertifikat', $sertifikat->id_sertifikat)->get();
        return view('sertifikat.cetak_gabung', compact('sertifikat', 'penilaians'));
    }

    public function cetakGabungview($id_sertifikat)
    {
        try {
            $sertifikat = SertifikatPKL::findOrFail($id_sertifikat);
            $penilaians = Penilaian::where('id_sertifikat', $id_sertifikat)->get();

            return view('sertifikat.cetak_gabunganview', compact('sertifikat', 'penilaians'));
        } catch (\Exception $e) {
            Log::error('Error in cetakGabungview: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
    }

    public function cetakGabung($id)
    {
        try {
            // Mengambil data sertifikat dan penilaian
            $sertifikat = SertifikatPKL::findOrFail($id);
            $penilaians = Penilaian::where('id_sertifikat', $id)->get();

            // Render view 'cetak_gabungan' menjadi HTML
            $htmlContent = view('sertifikat.cetak_gabungan', compact('sertifikat', 'penilaians'))->render();

            // Buat instance PDF dari HTML menggunakan facade
            // Menggunakan facade 'Pdf' yang lebih ringkas
            $pdf = Pdf::loadHTML($htmlContent);
            
            // Mengatur opsi Dompdf untuk mendukung gambar eksternal (dari URL)
            // Ini sangat penting jika Anda menggunakan public_path() atau URL::asset()
            $pdf->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
            ]);
            
            // Mengatur ukuran kertas dan orientasi
            $pdf->setPaper('A4', 'portrait');
            // return $pdf;

            // Menentukan nama file PDF yang akan diunduh
            $fileName = 'sertifikat_gabungan_' . str_replace(' ', '_', $sertifikat->nama_lengkap) . '_' . date('Y-m-d') . '.pdf';

            // Mengunduh file PDF ke browser
            return $pdf->download($fileName);

        } catch (\Exception $e) {
            // Log error jika terjadi kesalahan dan kembalikan pesan error
            Log::error('Error in cetakGabung: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat PDF gabungan: ' . $e->getMessage());
        }
    }

    public function statistikMagang()
    {
        $data = SertifikatPKL::select('bidang', DB::raw('count(*) as total'))
            ->where('sts_diambil', false) 
            ->whereDate('tgl_mulai', '<=', now())
            ->where('tgl_selesai', '>=', now())
            ->groupBy('bidang')
            ->get();

        return view('dashboard.statistik', compact('data'));
    }

    // Method tambahan untuk debugging
    public function debugData()
    {
        if (app()->environment('local')) {
            $total = SertifikatPKL::count();
            $byMentor = SertifikatPKL::where('created_id', Auth::id())->count();
            
            return response()->json([
                'total_data' => $total,
                'data_by_mentor' => $byMentor,
                'user_id' => Auth::id(),
                'sample_data' => SertifikatPKL::take(5)->get()
            ]);
        }
        
        return abort(404);
    }
    public function getSertifikatData(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $searchValue = $request->input('search.value');
        $orderColumnIndex = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');
        
        $columns = ['id_sertifikat', 'nama_lengkap', 'asal_sekolah', 'jurusan', 'bidang', 'tgl_mulai', 'tgl_selesai'];
        $orderColumn = $columns[$orderColumnIndex];

        // Query dasar untuk mengambil data sertifikat dari model SertifikatPKL
        $query = SertifikatPKL::select('id_sertifikat', 'nama_lengkap', 'asal_sekolah', 'jurusan', 'bidang', 'tgl_mulai', 'tgl_selesai');
        
        // Menghitung total records tanpa filter
        $totalRecords = $query->count();
        
        // Menerapkan filter pencarian
        if (!empty($searchValue)) {
            $query->where('nama_lengkap', 'LIKE', "%{$searchValue}%")
                  ->orWhere('asal_sekolah', 'LIKE', "%{$searchValue}%")
                  ->orWhere('bidang', 'LIKE', "%{$searchValue}%")
                  ->orWhere('jurusan', 'LIKE', "%{$searchValue}%")
                  ->orWhere('id_sertifikat', 'LIKE', "%{$searchValue}%");
        }
        
        // Menghitung total records setelah filter
        $recordsFiltered = $query->count();
        
        // Menerapkan pengurutan
        $query->orderBy($orderColumn, $orderDir);
        
        // Menerapkan batasan untuk pagination
        $certificates = $query->skip($start)->take($length)->get();

        // Mengambil data presensi dari tabel attendances
        $attendanceData = Attendance::select('id_sertifikat', 'statua as status_kehadiran', DB::raw('count(*) as count'))
                                    ->whereIn('id_sertifikat', $certificates->pluck('id_sertifikat'))
                                    ->groupBy('id_sertifikat', 'statua')
                                    ->get()
                                    ->groupBy('id_sertifikat');

        // Memformat data untuk DataTables
        $formattedData = $certificates->map(function ($certificate) use ($attendanceData) {
            $hadir = $attendanceData->get($certificate->id_sertifikat)?->where('status_kehadiran', 'Hadir')->first()?->count ?? 0;
            $izin = $attendanceData->get($certificate->id_sertifikat)?->where('status_kehadiran', 'Izin')->first()?->count ?? 0;
            $sakit = $attendanceData->get($certificate->id_sertifikat)?->where('status_kehadiran', 'Sakit')->first()?->count ?? 0;

            // Menambahkan keterangan presensi ke objek sertifikat
            $certificate->presensi = "Hadir: {$hadir}, Izin: {$izin}, Sakit: {$sakit}";
            
            return $certificate;
        });

        // Mengembalikan respons JSON
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($totalRecords),
            'recordsFiltered' => intval($recordsFiltered),
            'data' => $formattedData,
        ]);

    }

    // Ambil profile saat login
public function getProfile(Request $request)
{
    $user = $request->user();

    // ambil data sertifikat BUKAN berdasarkan user id
    $profile = SertifikatPKL::where('id_sertifikat', $user->id_sertifikat)->first();

    return response()->json([
        'user' => [
            'id' => $user->id,
            'username' => $user->username,
            'role' => $user->role,
        ],
        'profile' => $profile,
    ]);
}



    // public function getProfile()
    // {
    //     $user = Auth::user();

    //     // Ambil data sertifikat berdasarkan relasi
    //     $sertifikat = $user->sertifikat;

    //     if (!$sertifikat) {
    //         return response()->json(['message' => 'Data profil tidak ditemukan'], 404);
    //     }

    //     // Sembunyikan kolom tertentu
    //     $filteredProfile = collect($sertifikat->toArray())->except([
    //         'no_sertifikat',
    //         'nik_pembimbing',
    //         'jabatan_pembimbing',
    //         'created_at',
    //         'updated_at'
    //     ]);

    //     return response()->json([
    //         'user' => [
    //             'id' => $user->id,
    //             'username' => $user->username,
    //             'role' => $user->role,
    //         ],
    //         'profile' => $filteredProfile
    //     ]);
    // }


//   terakhir ini, yzng dibawah menggantikan ini
// public function updateProfile(Request $request)
// {
//     $user = Auth::user();

//     // 🔹 Pastikan user punya sertifikat
//     $sertifikat = $user->id_sertifikat;
//     if (!$sertifikat) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Data profil tidak ditemukan untuk pengguna ini.'
//         ], 404);
//     }

//     // 🔹 Validasi input
//     $validatedData = $request->validate([
//         'nama_lengkap' => 'sometimes|string|max:50',
//         'nim_nis' => 'sometimes|string|max:25',
//         'asal_sekolah' => 'sometimes|string|max:100',
//         'jurusan' => 'sometimes|string|max:100',
//         'tgl_lahir' => 'sometimes|date',
//         'tempat_lahir' => 'sometimes|string|max:50',
//     ]);

//     // 🔹 Update data yang dikirim
//     $sertifikat->fill($validatedData);
//     $sertifikat->save();

//     return response()->json([
//         'success' => true,
//         'message' => 'Profil berhasil diperbarui!',
//         'profile' => $sertifikat->only([
//             'nama_lengkap',
//             'nim_nis',
//             'asal_sekolah',
//             'jurusan',
//             'tgl_lahir',
//             'tempat_lahir'
//         ])
//     ], 200);
// }

public function updateProfile(Request $request)
{
    $user = Auth::user();
    // $user = auth()->user(); // dari Sanctum
    $idSertifikat = $user->id_sertifikat; // AMBIL id_sertifikat dari tbl_login

    if (!$idSertifikat) {
        return response()->json([
            'success' => false,
            'message' => 'User tidak memiliki id sertifikat.'
        ], 404);
    }

    // CARI DI tbl_sertifikat_pkl BERDASARKAN id_sertifikat
    $profil = SertifikatPKL::where('id_sertifikat', $idSertifikat)->first();

    if (!$profil) {
        return response()->json([
            'success' => false,
            'message' => 'Data profil tidak ditemukan.'
        ], 404);
    }

    // UPDATE DATA
    $profil->update([
        'nama_lengkap' => $request->nama_lengkap,
        'asal_sekolah' => $request->asal_sekolah,
        'nim_nis' => $request->nim_nis,
        'tempat_lahir' => $request->tempat_lahir,
        'tgl_lahir' => $request->tgl_lahir,
        'jurusan' => $request->jurusan,
        'bidang' => $request->bidang,
        'nm_pembimbing' => $request->nm_pembimbing,
        'jabatan_pembimbing' => $request->jabatan_pembimbing,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Profil berhasil diperbarui.'
    ]);
}


// mau update profilenya
// Bagian update profile
// public function updateProfile(Request $request)
// {
//     $user = Auth::user();
//     $sertifikat = SertifikatPKL::where('nim_nis', $user->username)->first();

//     if (!$sertifikat) {
//         return response()->json(['message' => 'Data profil tidak ditemukan'], 404);
//     }

//     // Validasi data yang boleh diupdate
//     $validatedData = $request->validate([
//         'nama_lengkap' => 'sometimes|string|max:50',
//         'asal_sekolah' => 'sometimes|string|max:50',
//         'jurusan' => 'sometimes|string|max:100',
//         'bidang' => 'sometimes|string|max:50',
//         'tgl_lahir' => 'sometimes|date',
//         'tempat_lahir' => 'sometimes|string|max:50',
//         'no_sertifikat' => 'sometimes|string|max:50',
//         'tgl_sertifikat' => 'sometimes|date',
//         'nm_pembimbing' => 'sometimes|string|max:50',
//         'nik_pembimbing' => 'sometimes|string|max:25',
//         'jabatan_pembimbing' => 'sometimes|string|max:50',
//     ]);

//     // Pakai update tanpa timestamps
//     $sertifikat->fill($validatedData);
//     $sertifikat->save();

//     return response()->json([
//         'message' => 'Profil berhasil diperbarui',
//         'data' => $sertifikat
//     ]);
// }


// // Bagian create profile
// public function createProfile(Request $request)
// {
//     $user = Auth::user();

//     // Cek kalau sudah punya sertifikat, jangan buat lagi
//     if ($user->id_sertifikat) {
//         return response()->json([
//             'message' => 'Profil sudah ada, gunakan endpoint update untuk mengubah.'
//         ], 400);
//     }

//     $validatedData = $request->validate([
//         'nama_lengkap' => 'required|string|max:100',
//         'asal_sekolah' => 'required|string|max:100',
//         'nim_nis' => 'required|string|max:50|unique:tbl_sertifikat_pkl,nim_nis',
//         'tempat_lahir' => 'nullable|string|max:50',
//         'tgl_lahir' => 'nullable|date',
//         'jurusan' => 'nullable|string|max:100',
//         'bidang' => 'nullable|string|max:100',
//         'tgl_mulai' => 'nullable|date',
//         'tgl_selesai' => 'nullable|date',
//         'tgl_sertifikat' => 'nullable|date',
//         'nm_pembimbing' => 'nullable|string|max:100',
//         'nik_pembimbing' => 'nullable|string|max:50',
//         'jabatan_pembimbing' => 'nullable|string|max:50',
//         'no_sertifikat' => 'nullable|string|max:50',
//         'nm_kadis' => 'nullable|string|max:100',
//         'nip_kadis' => 'nullable|string|max:50',
//         'aprove_pembimbing' => 'nullable|integer',
//         'approve_kadis' => 'nullable|integer',
//         'sts_diambil' => 'nullable|integer',
//     ]);

//     // Buat sertifikat baru
//     $sertifikat = SertifikatPKL::create([
//         ...$validatedData,
//         'tgl_mulai' => $request->input('tgl_mulai', now()),
//         'tgl_selesai' => $request->input('tgl_selesai', now()->addMonth()),
//         'tgl_sertifikat' => $request->input('tgl_sertifikat', now()),
//         'nm_pembimbing' => $request->input('nm_pembimbing', 'Belum ditentukan'),
//         'nik_pembimbing' => $request->input('nik_pembimbing', '-'),
//         'jabatan_pembimbing' => $request->input('jabatan_pembimbing', '-'),
//         'no_sertifikat' => $request->input('no_sertifikat', 'PKL-' . now()->year . '-' . $request->nim_nis),
//         'nm_kadis' => $request->input('nm_kadis', 'Belum ditentukan'),
//         'nip_kadis' => $request->input('nip_kadis', '-'),
//         'aprove_pembimbing' => $request->input('aprove_pembimbing', 0),
//         'approve_kadis' => $request->input('approve_kadis', 0),
//         'sts_diambil' => $request->input('sts_diambil', 0),
//         'created_id' => $user->id,
//     ]);

//     // Update relasi user → sertifikat
//     $user->id_sertifikat = $sertifikat->id_sertifikat;
//     $user->save();

//     return response()->json([
//         'message' => 'Profil berhasil dibuat',
//         'data' => $sertifikat
//     ]);
// }



// /**
//  * ✅ Menampilkan daftar siswa yang belum disetujui pembimbing
//  */
public function pending()
    {
        $pending = User::with('sertifikat') // 🔹 tambahkan ini
                ->where('role', 'siswa')
                ->where('aprove_pembimbing', 0)
                ->get();

        return view('mentor.pending', compact('pending'));

    }


// /**
//  * ✅ Approve akun siswa + isi data sertifikatnya
//  */
public function approve($id)
{
    $login = Login::findOrFail($id);

    if (is_null($login->id_sertifikat)) {
        return redirect()
            ->back()
            ->with('error', 'Siswa belum mengisi data sertifikat. Silakan isi terlebih dahulu.');
    }

    $login->update([
        'aprove_pembimbing' => 1,
    ]);

    if ($login->sertifikat) {
        $login->sertifikat->update([
            'aprove_pembimbing' => 1,
        ]);
    }

    return redirect()
        ->route('mentor.pending')
        ->with('success', 'Akun siswa berhasil disetujui oleh pembimbing!');
}

// // public function approve($id)
// // {
// //     $user = User::findOrFail($id);

// //     if (!$user->sertifikat) {
// //         return redirect()->back()->with('error', 'Data siswa belum lengkap!');
// //     }

// //     $user->aprove_pembimbing = 1;
// //     $user->save();

// //     return redirect()->back()->with('success', 'Siswa berhasil disetujui.');
// // }

  public function showFillForm($id)
    {
        $login = Login::findOrFail($id);
        return view('mentor.fillData', compact('login'));
    }

public function storeFillData(Request $request, $id)
{
    $request->validate([
        'nama_lengkap'   => 'required|string|max:255',
        'asal_sekolah'   => 'required|string|max:255',
        'nim_nis'        => 'required|string|max:50|unique:tbl_sertifikat_pkl,nim_nis',
        'tempat_lahir'   => 'required|string|max:100',
        'tgl_lahir'      => 'required|date',
        'jurusan'        => 'required|string|max:255',
        'tgl_mulai'      => 'required|date',
        'tgl_selesai'    => 'required|date|after_or_equal:tgl_mulai',
        'no_sertifikat'  => 'nullable|string|max:100',
        'nik_pembimbing' => 'required|string|max:100',
        'nm_pembimbing'  => 'required|string|max:255',
        'bidang'         => 'nullable|string|max:255',
        'nm_kadis'       => 'nullable|string|max:255',
        'tgl_sertifikat' => 'required|date',
    ]);

    // 🔹 Ambil user dari tabel login
    $login = Login::findOrFail($id);

    // 🔹 Simpan sertifikat baru
    $sertifikat = SertifikatPKL::create([
        'nama_lengkap'   => $request->nama_lengkap,
        'asal_sekolah'   => $request->asal_sekolah,
        'nim_nis'        => $request->nim_nis,
        'tempat_lahir'   => $request->tempat_lahir,
        'tgl_lahir'      => $request->tgl_lahir,
        'jurusan'        => $request->jurusan,
        'tgl_mulai'      => $request->tgl_mulai,
        'tgl_selesai'    => $request->tgl_selesai,
        'no_sertifikat'  => $request->no_sertifikat,
        'nik_pembimbing' => $request->nik_pembimbing,
        'jabatan_pembimbing' => $request->jabatan_pembimbing,
        'nm_pembimbing'  => $request->nm_pembimbing,
        'bidang'         => $request->bidang,
        'nm_kadis'       => $request->nm_kadis,
        'nip_kadis'      => $request->nip_kadis,
        'approve_kadis'  => $request->approve_kadis,
        'tgl_sertifikat' => $request->tgl_sertifikat,
        'aprove_pembimbing' => 1,
        'sts_diambil' => 0,
        'created_id'     => Auth::id(),
    ]);
    

    // 🔹 Update tabel login supaya nyambung ke sertifikat barusan
    $login->update([
        'id_sertifikat' => $sertifikat->id_sertifikat,
        'aprove_pembimbing' => 1,
    ]);

    return redirect()
        ->route('mentor.pending')
        ->with('success', 'Data sertifikat berhasil disimpan untuk ' . $login->username);
}





}