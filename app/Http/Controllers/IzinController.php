<?php

namespace App\Http\Controllers;

use App\Http\Requests\IzinRequest;
use App\Models\Izin;
use Illuminate\Support\Facades\Auth;

class IzinController extends Controller
{
    // List izin user login
    public function index()
    {
        try {
            $userId = Auth::id();

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }

            $izins = Izin::where('user_id', $userId)
                ->orderBy('tanggal', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $izins
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Ajukan izin baru
    public function store(IzinRequest $request)
    {
        $userId = Auth::id();

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak terautentikasi'
            ], 401);
        }

        $izin = Izin::create([
            'user_id' => $userId,
            'tanggal' => $request->tanggal,
            'alasan'  => $request->alasan,
            'status'  => $request->status ?? 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Izin berhasil diajukan',
            'data' => $izin
        ], 201);
    }

    // Update status izin (hanya admin/mentor)
    public function update(IzinRequest $request, $id)
    {
        $izin = Izin::findOrFail($id);

        $izin->status = $request->status ?? $izin->status;
        $izin->save();

        return response()->json([
            'success' => true,
            'message' => 'Status izin berhasil diperbarui',
            'data' => $izin
        ]);
    }
}
