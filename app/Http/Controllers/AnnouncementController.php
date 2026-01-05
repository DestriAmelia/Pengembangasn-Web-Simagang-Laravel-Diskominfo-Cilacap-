<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    try {
        // optional: ambil per halaman (pagination)
        $perPage = $request->input('per_page', 10); // default 10
        $page = $request->input('page', 1);

        $query = Announcement::orderBy('published_at', 'desc')
                             ->orderBy('created_at', 'desc');

        // optional: filter search
        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }

        $announcements = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $announcements->items(),
            'pagination' => [
                'total' => $announcements->total(),
                'per_page' => $announcements->perPage(),
                'current_page' => $announcements->currentPage(),
                'last_page' => $announcements->lastPage(),
            ]
        ]);
    } catch (\Exception $e) {
        Log::error('Error fetching announcements: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat mengambil data pengumuman'
        ], 500);
    }
}

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title'        => 'required|string|max:255',
                'type'         => 'nullable|string|max:100',
                'content'      => 'required|string',
                'published_at' => 'required|date',
            ]);

            // Tambahkan created_by dari user login jika ada, fallback ke 1
            $validatedData['created_by'] = optional($request->user())->id ?? 1;

            $announcement = Announcement::create($validatedData);

            return response()->json([
                'success'      => true,
                'message'      => 'Pengumuman berhasil ditambahkan!',
                'announcement' => $announcement
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan pengumuman'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $announcement = Announcement::findOrFail($id);

            return response()->json([
                'success' => true,
                'data'    => $announcement
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Pengumuman tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $announcement = Announcement::findOrFail($id);

            $validatedData = $request->validate([
                'title'        => 'required|string|max:255',
                'type'         => 'nullable|string|max:100',
                'content'      => 'required|string',
                'published_at' => 'required|date',
            ]);

            $announcement->update($validatedData);

            return response()->json([
                'success'      => true,
                'message'      => 'Pengumuman berhasil diperbarui!',
                'announcement' => $announcement->fresh()
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui pengumuman'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $announcement = Announcement::findOrFail($id);
            $announcementTitle = $announcement->title;

            $announcement->delete();

            return response()->json([
                'success' => true,
                'message' => "Pengumuman '{$announcementTitle}' berhasil dihapus!"
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus pengumuman'
            ], 500);
        }
    }
}
