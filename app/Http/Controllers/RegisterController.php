<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\SertifikatPKL;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    // Menampilkan form registrasi sekaligus data chart
    public function showRegistrationForm()
    {
        $chartData = $this->getChartData();
        return view('auth.register', [
            'chartData' => $chartData
        ]);
    }

    // Proses registrasi
    public function register(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'username' => [
                'required',
                'string',
                'max:255',
                'unique:tbl_login,username', // Cek username unik
            ],
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:mentor,siswa',
        ]);

        if ($validator->fails()) {
            return redirect()->route('register')
                ->withErrors($validator)
                ->withInput();
        }

        // Siapkan variabel id_sertifikat
        $idSertifikat = null;

        // Jika role siswa, ambil id_sertifikat dari tabel sertifikat berdasarkan nim_nis
        if ($request->role === 'siswa') {
            $sertifikat = SertifikatPKL::where('nim_nis', $request->username)->first();

            if (!$sertifikat) {
                return redirect()->route('register')
                    ->with('error', 'NIM/NIS tidak ditemukan di data sertifikat.')
                    ->withInput();
            }

            $idSertifikat = $sertifikat->id_sertifikat;
        }

        // Simpan data user ke tbl_login
        $user = User::create([
            'username' => $request->username,
            'pass' => Hash::make($request->password),
            'role' => $request->role,
            'id_sertifikat' => $idSertifikat,
        ]);

        // Jika siswa, update kolom created_id di tbl_sertifikat_pkl
        if ($request->role === 'siswa') {
            $sertifikat->update(['created_id' => $user->id]);
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }


    // Mengambil data untuk chart pendaftaran siswa per sekolah
    private function getChartData()
    {
        $schools = DB::table('tbl_sertifikat_pkl')
            ->groupBy('asal_sekolah')
            ->select('asal_sekolah', DB::raw('count(*) as student_count'))
            ->get();

        $labels = [];
        $data = [];

        foreach ($schools as $school) {
            $labels[] = $school->asal_sekolah;
            $data[] = $school->student_count;
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'title' => 'Jumlah Siswa Magang per Sekolah',
        ];
    }
}