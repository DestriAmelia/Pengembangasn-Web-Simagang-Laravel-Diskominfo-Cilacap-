<?php

namespace App\Http\Controllers;

use App\Models\SertifikatPKL;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MentorAttendanceController extends Controller
{
    /**
     * Menampilkan halaman daftar kehadiran yang dikelola oleh mentor.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Sesuaikan nama view dengan yang Anda gunakan
        return view('mentor.attendance.list');
    }

    /**
     * Mengambil data presensi untuk DataTables.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAttendanceData(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $length = $request->input('length');
        $searchValue = $request->input('search.value');
        $orderColumnIndex = $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir');
        
        // Sesuaikan kolom ini dengan nama kolom di tabel SertifikatPKL
        $columns = ['id_sertifikat', 'nama_lengkap', 'asal_sekolah', 'jurusan', 'bidang','tgl_mulai', 'tgl_selesai'];
        $orderColumn = $columns[$orderColumnIndex];

        // Query dasar untuk mengambil data sertifikat dari model SertifikatPKL
        $query = SertifikatPKL::select('id_sertifikat', 'nama_lengkap', 'asal_sekolah', 'jurusan', 'bidang','tgl_mulai', 'tgl_selesai');
        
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
        $students = $query->skip($start)->take($length)->get();

        // Mengambil data presensi dari tabel attendances
        $attendanceData = Attendance::select('id_sertifikat', 'status as status_kehadiran', DB::raw('count(*) as count'))
                                    ->whereIn('id_sertifikat', $students->pluck('id_sertifikat'))
                                    ->groupBy('id_sertifikat', 'status')
                                    ->get()
                                    ->groupBy('id_sertifikat');

        // Memformat data untuk DataTables
        $formattedData = $students->map(function ($student) use ($attendanceData) {
            $hadir = $attendanceData->get($student->id_sertifikat)?->where('status_kehadiran', 'Hadir')->first()?->count ?? 0;
            $izin = $attendanceData->get($student->id_sertifikat)?->where('status_kehadiran', 'Izin')->first()?->count ?? 0;
            $alpa = $attendanceData->get($student->id_sertifikat)?->where('status_kehadiran', 'Alpa')->first()?->count ?? 0;

            // Menambahkan keterangan presensi ke objek siswa
            $student->presensi = "Hadir: {$hadir}, Izin: {$izin}, Alpa: {$alpa}";
            
            return $student;
        });

        // Mengembalikan respons JSON
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($totalRecords),
            'recordsFiltered' => intval($recordsFiltered),
            'data' => $formattedData,
        ]);
    }

    public function izinList()
    {
        $izin = Attendance::with('sertifikat')
            ->where('status', 'Izin') // kalau di DB kamu lowercase jadi 'izin'
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('mentor.izin', compact('izin'));
    }

    /**
     * Approve izin (dipanggil mentor).
     */
    public function approveIzin($id)
    {
        // update kolom approved_status menjadi 'approved'
        Attendance::where('id', $id)->update(['approved_status' => 'approved']);

        return back()->with('success', 'Izin berhasil disetujui.');
    }

    /**
     * Reject/deny izin (dipanggil mentor).
     */
    public function rejectIzin($id)
    {
        Attendance::where('id', $id)->update(['approved_status' => 'rejected']);

        return back()->with('success', 'Izin berhasil ditolak.');
    }


}
