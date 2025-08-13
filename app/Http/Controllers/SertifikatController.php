<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use Illuminate\Http\Request;
use App\Models\SertifikatPKL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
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

            SertifikatPKL::create($validatedData);

            return redirect()->route('mentor.index')->with('success', 'Sertifikat berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error storing sertifikat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data.')->withInput();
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
}
