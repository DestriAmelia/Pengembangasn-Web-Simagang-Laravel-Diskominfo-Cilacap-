<?php
 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\User; // Menggunakan model User yang telah disesuaikan
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    
    public function showLoginForm()
    {
        // Jika user sudah login, redirect ke dashboard sesuai role
        if (Auth::check()) {
            $user = Auth::user();
            switch ($user->role) {
                case 'siswa':
                    return redirect()->route('siswa.dashboard');
                case 'mentor':
                    return redirect()->route('mentor.dashboard');
                default:
                    return redirect()->route('dashboard');
            }
        }

        // Get chart data
        $chartData = $this->getChartData();
        
        // Tambahkan statistik tambahan untuk dashboard
        $totalStudents = array_sum($chartData['data']);
        $totalPartners = count($chartData['labels']);
        
        return view('auth.login', [
            'chartData' => $chartData,
            'totalStudents' => $totalStudents,
            'totalPartners' => $totalPartners
        ]);
    }

    public function login(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        
        // Log data request untuk debugging
        Log::info('Login attempt:', ['username' => $request->username]);

        // Gunakan Auth::attempt dengan kredensial yang sesuai
        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            // Autentikasi berhasil
            $request->session()->regenerate();

            $user = Auth::user(); // Dapatkan user yang telah diautentikasi
           
            // Set session id_user
            session(['id_user' => $user->id]);
            
            // Redirect berdasarkan role
            switch ($user->role) {
                case 'siswa':
                    return redirect()->route('siswa.dashboard')->with('success', 'Selamat datang, ' . $user->username);
                case 'mentor':
                    return redirect()->route('mentor.dashboard')->with('success', 'Selamat datang, ' . $user->username);
                default:
                    return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . $user->username);
            }
        } else {
             // Autentikasi gagal
            return redirect()->route('login')->with('error', 'Username atau password salah.');
        }
    }
    public function keluar(){
        // Log untuk debugging
        Log::info('Logout attempt for user: ' . (Auth::check() ? Auth::user()->username : 'Unknown'));
        
        // Simpan informasi user sebelum logout (untuk keperluan log)
        $username = Auth::check() ? Auth::user()->username : null;
            // Logout user
        Auth::logout();

        // Hapus semua data session
        Session::flush();

        // Invalidate session
        Session::invalidate();

        // Regenerate CSRF token
        Session::regenerateToken();
        // Log successful logout
        if ($username) {
            Log::info('User logged out successfully: ' . $username);
        }

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    public function logout(Request $request)
    {
        try {
            // Log untuk debugging
            Log::info('Logout attempt for user: ' . (Auth::check() ? Auth::user()->username : 'Unknown'));
            
            // Simpan informasi user sebelum logout (untuk keperluan log)
            $username = Auth::check() ? Auth::user()->username : null;
            
            // Logout Laravel auth
            Auth::logout();

            // Hapus semua session data
            $request->session()->flush();
            
            // Invalidate session & regenerate token
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Log successful logout
            if ($username) {
                Log::info('User logged out successfully: ' . $username);
            }

            // Redirect ke halaman login dengan pesan sukses
            return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
            
        } catch (\Exception $e) {
            // Log error jika terjadi masalah
            Log::error('Logout error: ' . $e->getMessage());
            
            // Force logout dan redirect ke login
            Auth::logout();
            $request->session()->flush();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')->with('info', 'Anda telah keluar dari sistem.');
        }
    }

    private function getChartData()
    {
        try {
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
            
            // Jika tidak ada data, berikan data dummy
            if (empty($labels)) {
                $labels = ['Sekolah A', 'Sekolah B', 'Sekolah C'];
                $data = [5, 3, 7];
            }

            return [
                'labels' => $labels,
                'data' => $data,
                'title' => 'Jumlah Siswa Magang per Sekolah',
            ];
        } catch (\Exception $e) {
            Log::error('Error fetching chart data: ' . $e->getMessage());
            
            // Return dummy data jika terjadi error
            return [
                'labels' => ['Sekolah A', 'Sekolah B', 'Sekolah C'],
                'data' => [5, 3, 7],
                'title' => 'Jumlah Siswa Magang per Sekolah',
            ];
        }
    }
    
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }
    
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);
        
        // Logika untuk mengirim email reset password
        // ...
        
        return back()->with('status', 'Link reset password telah dikirim ke email Anda.');
    }
}