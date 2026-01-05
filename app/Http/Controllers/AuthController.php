<?php

namespace App\Http\Controllers;

use App\Models\Login;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\SertifikatPKL;


class AuthController extends Controller
{
    /**
     * Register user baru
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:tbl_login,username',
            'password' => 'required|min:6',
            'role'     => 'required',
        ]);

        $user = User::create([
            'username' => $request->username,
            'pass'     => Hash::make($request->password),
            'role'     => $request->role,
            'aprove_pembimbing' => 0, // ✅ default: belum di-approve
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil. Tunggu pembimbing untuk approve sebelum bisa login.',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    /**
     * Login user
     */

    public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $user = User::where('username', $request->username)->first();

    if (!$user || !Hash::check($request->password, $user->pass)) {
        return response()->json([
            'success' => false,
            'message' => 'Login gagal, username atau password salah'
        ], 401);
    }

    // cek approve
    if ($user->aprove_pembimbing != 1) {
        return response()->json([
            'success' => false,
            'message' => 'Akun belum disetujui oleh pembimbing.'
        ], 403);
    }

    $user->tokens()->delete(); // hapus semua token lama

    // generate token
    $token = $user->createToken('auth_token')->plainTextToken;

    if (!$token) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal membuat token, hubungi admin.'
        ], 500);
    }

    // cari sertifikat
    $profile = SertifikatPKL::where('nim_nis', $user->username)->first();

    // kalau ketemu sertifikat, update id_sertifikat di table login
    if ($profile && $user->id_sertifikat !== $profile->id_sertifikat) {
        $user->update([
            'id_sertifikat' => $profile->id_sertifikat
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Login sukses',
        'user' => [
            'id' => $user->id,
            'username' => $user->username,
            'role' => $user->role,
            'id_sertifikat' => $user->id_sertifikat,
        ],
        'profile' => $profile, // bisa null
        'token' => $token,
    ], 200);
}

    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'username' => 'required',
    //         'password' => 'required'
    //     ]);

    //     $user = User::where('username', $request->username)->first();

    //     if (!$user || !Hash::check($request->password, $user->pass)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Login gagal, username atau password salah'
    //         ], 401);
    //     }

    //     // ✅ Tambahkan cek apakah sudah disetujui pembimbing
    //     if ($user->aprove_pembimbing != 1) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Akun belum disetujui oleh pembimbing. Silakan tunggu konfirmasi.'
    //         ], 403);
    //     }

    //     // buat token
    //     $token = $user->createToken('auth_token')->plainTextToken;

    //     // // ambil profile dari relasi sertifikat (nim_nis == username)
    //     $profile = SertifikatPKL::where('nim_nis', $user->username)->first();

    //     return response()->json([
    //     'success' => true,
    //     'message' => 'Login sukses',
    //     'user' => [
    //         'id' => $user->id,
    //         'username' => $user->username,
    //         'role' => $user->role,
    //         'id_sertifikat' => $user->id_sertifikat, // <—— ini wajib buat attendance
    //     ],
    //     'profile' => $profile, // boleh null
    //     'token' => $token,
    //     ]);
    //     // return response()->json([
    //     //     'success' => true,
    //     //     'message' => 'Login sukses',
    //     //     'user'    => $user,
    //     //     'profile' => $profile,
    //     //     'token'   => $token,
    //     // ]);
    // }

    /**
     * Profile user (untuk cek siapa yang login)
     */
   public function profile(Request $request)
{
    $user = $request->user()->load('sertifikatPKL');

    return response()->json([
        'success' => true,
        'message' => 'Profile user',
        'data'    => [
            'id'       => $user->id,
            'username' => $user->username,
            'role'     => $user->role,
            'profile'  => $user->sertifikatPKL, // langsung dari relasi
        ],
    ]);
}

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }
}

//    

// class AuthController extends Controller
// {
//     /**
//      * Register user baru
//      */
//     public function register(Request $request)
//     {
//         $request->validate([
//             'username' => 'required|unique:tbl_login,username',
//             'password' => 'required|min:6',
//             'role'     => 'required',
//         ]);

//         $user = User::create([
//             'username' => $request->username,
//             'pass'     => Hash::make($request->password),
//             'role'     => $request->role,
//         ]);

//         $token = $user->createToken('auth_token')->plainTextToken;

//         return response()->json([
//             'success' => true,
//             'message' => 'Registrasi berhasil',
//             'user'    => $user,
//             'token'   => $token,
//         ], 201);
//     }

//     /**
//      * Login user
//      */
//     public function login(Request $request)
//     {
//         $request->validate([
//             'username' => 'required',
//             'password' => 'required'
//         ]);

//         $user = User::where('username', $request->username)->first();

//         if (!$user || !Hash::check($request->password, $user->pass)) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Login gagal, username atau password salah'
//             ], 401);
//         }

//         // buat token
//         $token = $user->createToken('auth_token')->plainTextToken;

//         // ambil profile dari relasi sertifikat (nim_nis == username)
//         $profile = SertifikatPKL::where('nim_nis', $user->username)->first();

//         return response()->json([
//             'success' => true,
//             'message' => 'Login sukses',
//             'user'    => $user,
//             'profile' => $profile,
//             'token'   => $token,
//         ]);
//     }

//     /**
//      * Profile user (untuk cek siapa yang login)
//      */
//     public function profile(Request $request)
// {
//     $user = $request->user()->load('sertifikatPKL');

//     if (!$user->sertifikatPKL) {
//         return response()->json([
//             'success' => true,
//             'message' => 'Profile user',
//             'data'    => [
//                 'id'       => $user->id,
//                 'username' => $user->username,
//                 'role'     => $user->role,
//                 'profile'  => null, // kalau sertifikat belum diinput mentor
//             ],
//         ]);
//     }

//     $sertifikat = $user->sertifikatPKL;

//     return response()->json([
//         'success' => true,
//         'message' => 'Profile user',
//         'data'    => [
//             'id'           => $user->id,
//             'username'     => $user->username,
//             'role'         => $user->role,
//             'nama_lengkap' => $sertifikat->nama_lengkap,
//             'nim_nis'      => $sertifikat->nim_nis,
//             'jurusan'      => $sertifikat->jurusan,
//             'asal_sekolah' => $sertifikat->asal_sekolah,
//             'tgl_mulai'    => $sertifikat->tgl_mulai,
//             'tgl_selesai'  => $sertifikat->tgl_selesai,
//             'no_sertifikat'=> $sertifikat->no_sertifikat,
//             'nm_pembimbing'=> $sertifikat->nm_pembimbing,
//             'bidang'       => $sertifikat->bidang,
//             'nm_kadis'     => $sertifikat->nm_kadis,
//         ],
//     ]);
// }


// /**
//  * Logout user
//  */
// public function logout(Request $request)
// {
//     // Hapus token yang sedang digunakan (logout hanya dari 1 device)
//     $request->user()->currentAccessToken()->delete();

//     return response()->json([
//         'success' => true,
//         'message' => 'Logout berhasil'
//     ]);
// }

// }