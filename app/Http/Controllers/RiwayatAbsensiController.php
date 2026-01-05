
// namespace App\Http\Controllers;

// use App\Models\Absensi;
// use Illuminate\Support\Facades\Auth;

// class RiwayatAbsensiController extends Controller
// {
//     // Lihat semua absensi milik user login
//     public function index()
//     {
//         $riwayat = Absensi::where('user_id', Auth::id())
//                           ->orderBy('tanggal', 'desc')
//                           ->get();

//         return response()->json([
//             'success' => true,
//             'data'    => $riwayat
//         ]);
//     }
// }
