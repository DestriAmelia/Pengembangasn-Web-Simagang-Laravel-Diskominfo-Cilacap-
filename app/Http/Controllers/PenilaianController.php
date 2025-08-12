<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\SertifikatPKL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session; // Import the Session facade
use App\Models\PdfDocument; // Import the PdfDocument model
use Illuminate\Support\Facades\Validator; // Import the Validator facade for PdfController
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage; // Import Storage facade

class PenilaianController extends Controller
{
    /**
     * Menampilkan daftar sertifikat PKL yang terkait dengan pengguna yang masuk.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        // Memeriksa apakah 'id_user' ada di sesi.
        // Asumsi: 'id_user' di sesi adalah ID pengguna yang sedang login,
        // dan 'created_id' di tabel SertifikatPKL merujuk pada ID pengguna yang membuat sertifikat tersebut.
        // if (Session::has('id_user')) { // Baris ini dan blok if/else terkait bisa dihapus jika tidak ada login session
            // $idUser = Session::get('id_user'); // Baris ini bisa dihapus jika tidak ada login session

            // Membangun query untuk sertifikat PKL.
            // Hapus atau komentari baris ini untuk menampilkan SEMUA siswa.
            // $query = SertifikatPKL::where('created_id', $idUser); // Filter berdasarkan created_id

            // Query utama untuk menampilkan semua sertifikat
            $query = SertifikatPKL::query(); // Mengambil semua data

            // Menambahkan kondisi pencarian jika ada parameter 'search' dalam request.
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('no_sertifikat', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('nama_lengkap', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('nim_nis', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('bidang', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('jurusan', 'LIKE', '%' . $searchTerm . '%');
                });
            }

            // Mengurutkan hasil berdasarkan 'id_sertifikat' secara descending dan melakukan paginasi.
            // Mengubah orderBy dari 'created_id' ke 'id_sertifikat' atau kolom lain yang relevan
            $sertifikats = $query->orderBy('id_sertifikat', 'desc')->paginate(10);

            // Mempertahankan parameter pencarian saat melakukan paginasi.
            $sertifikats->appends($request->query());

            return view('penilaian.index', compact('sertifikats'));
        // } else {
        //     // Mengarahkan ke halaman login jika 'id_user' tidak ada di sesi.
        //     return redirect()->route('login');
        // }
    }

    /**
     * Menampilkan detail nilai untuk sertifikat PKL tertentu.
     *
     * @param int $id ID sertifikat PKL
     * @return \Illuminate\View\View
     */
    public function detailNilai($id)
    {
        // Mencari sertifikat PKL berdasarkan ID, atau menghentikan eksekusi jika tidak ditemukan.
        $sertifikat = SertifikatPKL::findOrFail($id);

        // Mengambil semua penilaian yang terkait dengan sertifikat ini, diurutkan berdasarkan aspek.
        $penilaians = Penilaian::where('id_sertifikat', $id)
            ->orderBy('aspek')
            ->get();

        return view('penilaian.shownilai', compact('sertifikat', 'penilaians'));
    }

    /**
     * Menampilkan formulir untuk membuat penilaian baru.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create()
    {
        // Gunakan Session facade untuk mengakses data sesi
        if (Session::has('id_user')) {
            // Lanjutkan jika 'id_user' ada di sesi
            $sertifikats = SertifikatPKL::all();
            return view('penilaian.create', compact('sertifikats'));
        } else {
            // Redirect ke halaman login jika 'id_user' tidak ada di sesi
            return redirect()->route('login');
        }
    }

    /**
     * Menyimpan penilaian baru ke database.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Melakukan validasi data yang masuk.
        $request->validate([
            'aspek' => 'required|string|max:255',
            'nilai' => 'required|numeric',
            'ket' => 'nullable|string',
            'id_sertifikat' => 'required|exists:tbl_sertifikat_pkl,id_sertifikat'
        ]);

        // Membuat entri penilaian baru di database.
        Penilaian::create([
            'aspek' => $request->aspek,
            'nilai' => $request->nilai,
            'ket' => $request->ket,
            'id_sertifikat' => $request->id_sertifikat
        ]);

        // Mengarahkan kembali ke halaman detail nilai dengan pesan sukses.
        return redirect()->route('siswa.shownilai', $request->id_sertifikat)->with('success', 'Penilaian berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman cetak untuk penilaian sertifikat.
     * Catatan: Metode ini tampaknya hanya merender tampilan, bukan menghasilkan PDF.
     * Fungsi ekspor PDF ada di `exportToPDF`.
     *
     * @param int $id_sertifikat ID sertifikat PKL
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function cetak($id_sertifikat)
    {
        // Mengambil penilaian dan sertifikat terkait.
        $penilaians = Penilaian::where('id_sertifikat', $id_sertifikat)->get();
        $sertifikat = SertifikatPKL::find($id_sertifikat);

        // Mengarahkan kembali dengan pesan error jika sertifikat tidak ditemukan.
        if (!$sertifikat) {
            return redirect()->route('penilaian.index')->with('error', 'Data sertifikat tidak ditemukan.');
        }

        return view('penilaian.cetak', compact('penilaians', 'sertifikat'));
    }

    /**
     * Menampilkan formulir untuk mengedit penilaian yang sudah ada.
     *
     * @param Penilaian $penilaian Model Penilaian yang akan diedit (Route Model Binding)
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(Penilaian $penilaian)
    {
        // Gunakan Session facade untuk mengakses data sesi
        if (Session::has('id_user')) {
            // Lanjutkan jika 'id_user' ada di sesi
            $sertifikats = SertifikatPKL::all();
            return view('penilaian.edit', compact('penilaian', 'sertifikats'));
        } else {
            // Redirect ke halaman login jika 'id_user' tidak ada di sesi
            return redirect()->route('login');
        }
    }

    /**
     * Memperbarui penilaian yang sudah ada di database.
     *
     * @param Request $request
     * @param Penilaian $penilaian Model Penilaian yang akan diperbarui (Route Model Binding)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Penilaian $penilaian)
    {
        // Melakukan validasi data yang masuk.
        $request->validate([
            'aspek' => 'required|string|max:255',
            'nilai' => 'required|numeric',
            'ket' => 'nullable|string',
            'id_sertifikat' => 'required|exists:tbl_sertifikat_pkl,id_sertifikat'
        ]);

        // Memperbarui entri penilaian di database.
        $penilaian->update([
            'aspek' => $request->aspek,
            'nilai' => $request->nilai,
            'ket' => $request->ket,
            'id_sertifikat' => $request->id_sertifikat
        ]);

        // Mengarahkan kembali ke halaman detail nilai dengan pesan sukses.
        return redirect()->route('siswa.shownilai', $penilaian->id_sertifikat)->with('success', 'Penilaian berhasil diperbarui');
    }

    /**
     * Menghapus penilaian dari database.
     *
     * @param int $id ID penilaian yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Mencari penilaian berdasarkan ID, atau menghentikan eksekusi jika tidak ditemukan.
        $penilaian = Penilaian::findOrFail($id);
        $id_sertifikat = $penilaian->id_sertifikat; // Menyimpan ID sertifikat untuk redirect

        // Menghapus penilaian.
        $penilaian->delete();

        // Mengarahkan kembali ke halaman detail nilai dengan pesan sukses.
        return redirect()->route('siswa.shownilai', $id_sertifikat)
                             ->with('success', 'Aspek penilaian berhasil dihapus.');
    }

    /**
     * Mengekspor sertifikat penilaian ke format PDF.
     * Membutuhkan library 'barryvdh/laravel-dompdf' untuk berfungsi.
     *
     * @param int $id_sertifikat ID sertifikat PKL
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function exportToPDF($id_sertifikat)
    {
        // Mengambil penilaian dan sertifikat terkait.
        $penilaians = Penilaian::where('id_sertifikat', $id_sertifikat)->get();
        $sertifikat = SertifikatPKL::find($id_sertifikat);

        // Mengarahkan kembali dengan pesan error jika sertifikat tidak ditemukan.
        if (!$sertifikat) {
            return redirect()->route('penilaian.index')->with('error', 'Data sertifikat tidak ditemukan.');
        }

        // Membuat PDF dari tampilan 'penilaian.cetak'.
        // Asumsi 'dompdf.wrapper' sudah terdaftar sebagai service provider.
        $pdf = app('dompdf.wrapper')->loadView('penilaian.cetak', compact('sertifikat', 'penilaians'));
        $pdf->setPaper('A4', 'landscape')->setOption('margin', 0);

        // Menentukan nama file PDF.
        $fileName = 'sertifikat_' . $sertifikat->nim_nis . '.pdf';

        // Mengunduh file PDF.
        return $pdf->download($fileName);
    }

    /**
     * Menampilkan nilai untuk sertifikat PKL di halaman siswa.
     *
     * @param int $id_sertifikat ID sertifikat PKL
     * @return \Illuminate\View\View
     */
    public function showNilai($id_sertifikat)
    {
        // Mencari sertifikat PKL berdasarkan ID.
        $sertifikat = SertifikatPKL::find($id_sertifikat);

        // Ambil data penilaian terkait sertifikat
        $penilaians = Penilaian::where('id_sertifikat', $id_sertifikat)->get();

        // Cek jika data tidak ditemukan
        if (!$sertifikat || $penilaians->isEmpty()) {
            return view('siswa.nilai')->with('error', 'Data tidak ditemukan.');
        }

        // Kirim data ke view
        return view('siswa.nilai', compact('sertifikat', 'penilaians'));
    }

    public function uploadIndividual(Request $request)
    {
        // 1. Validasi data yang masuk dengan pesan custom
        $validator = Validator::make($request->all(), [
            'id_sertifikat' => [
                'required',
                'exists:tbl_sertifikat_pkl,id_sertifikat',
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'pdf_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:5120', // Maksimal 5MB (5 * 1024 KB)
            ],
        ], [
            // Custom error messages
            'id_sertifikat.required' => 'ID Sertifikat harus diisi.',
            'id_sertifikat.exists' => 'ID Sertifikat tidak valid atau tidak ditemukan.',
            'title.required' => 'Judul PDF harus diisi.',
            'title.max' => 'Judul PDF maksimal 255 karakter.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'pdf_file.required' => 'File PDF harus dipilih.',
            'pdf_file.file' => 'File yang diupload harus berupa file.',
            'pdf_file.mimes' => 'File harus berformat PDF.',
            'pdf_file.max' => 'Ukuran file maksimal 5MB.',
        ]);

        // 2. Mengembalikan respons JSON dengan error jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal. Periksa input Anda.',
                'errors' => $validator->errors()
            ], 422); // 422 Unprocessable Entity
        }

        try {
            $file = $request->file('pdf_file');
            
            // 3. Cari sertifikat berdasarkan hidden id_sertifikat
            $sertifikat = SertifikatPKL::find($request->id_sertifikat);

            if (!$sertifikat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sertifikat dengan ID: ' . $request->id_sertifikat . ' tidak ditemukan.'
                ], 404); // 404 Not Found
            }

            // --- BAGIAN INI DIHAPUS/DIKOMENTARI ---
            // 4. (DIHAPUS) Cek apakah sudah ada PDF dengan id_sertifikat yang sama
            /*
            $existingPdf = PdfDocument::where('id_sertifikat', $request->id_sertifikat)
                                        ->where('type', 'individual')
                                        ->first();
            
            if ($existingPdf) {
                return response()->json([
                    'success' => false,
                    'message' => 'PDF untuk sertifikat ' . $sertifikat->nama_lengkap . ' sudah ada. Hapus yang lama terlebih dahulu atau gunakan fitur update.'
                ], 409); // 409 Conflict
            }
            */
            // --- AKHIR BAGIAN YANG DIHAPUS ---

            // 5. Generate nama file yang aman
            $originalNameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $safeOriginalName = Str::slug($originalNameWithoutExt);
            
            // Format: timestamp_idSertifikat_sluggedOriginalName.pdf
            $filename = time() . '_' . $sertifikat->id_sertifikat . '_' . $safeOriginalName . '.' . $extension;

            // 6. Simpan file ke storage
            $path = $file->storeAs('pdfs/individual', $filename, 'public');
            
            if (!$path) {
                throw new \Exception('Gagal menyimpan file PDF ke storage.');
            }

            // 7. Simpan informasi file PDF ke database
            $pdfDocument = PdfDocument::create([
                'id_sertifikat' => $request->id_sertifikat,
                'nim_nis' => $sertifikat->nim_nis,
                'title' => $request->title,
                'description' => $request->description,
                'filename' => $filename,
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'uploaded_at' => now(),
                'type' => 'individual'
            ]);

            // 8. Log aktivitas (opsional)
            \Log::info('PDF berhasil diupload', [
                'id_sertifikat' => $request->id_sertifikat,
                'student_name' => $sertifikat->nama_lengkap,
                'filename' => $filename,
                'filesize' => $file->getSize(),
                'uploaded_by' => Auth::id() ?? 'guest'
            ]);

            // 9. Mengembalikan respons JSON sukses dengan data PDF yang diupload
            return response()->json([
                'success' => true,
                'message' => 'File PDF untuk ' . $sertifikat->nama_lengkap . ' berhasil diupload!',
                'data' => [
                    'pdf_url' => Storage::url($path), // URL publik untuk mengakses PDF
                    'pdf_title' => $pdfDocument->title,
                    'pdf_id' => $pdfDocument->id,
                    'student_name' => $sertifikat->nama_lengkap,
                    'id_sertifikat' => $sertifikat->id_sertifikat,
                    'file_size' => number_format($file->getSize() / 1024, 2) . ' KB'
                ]
            ], 200); // 200 OK

        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database errors
            \Log::error('Database error saat upload PDF: ' . $e->getMessage(), [
                'exception' => $e, 
                'request' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada database. Silakan coba lagi.'
            ], 500);
            
        } catch (\Exception $e) {
            // Handle general errors
            \Log::error('Gagal mengupload PDF: ' . $e->getMessage(), [
                'exception' => $e, 
                'request' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupload file: ' . $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
        
    }
}
