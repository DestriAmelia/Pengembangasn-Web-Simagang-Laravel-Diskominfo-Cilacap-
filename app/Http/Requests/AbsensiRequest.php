<!-- <?php

// namespace App\Http\Requests;

// use Illuminate\Foundation\Http\FormRequest;

// class AbsensiRequest extends FormRequest
// {
//     public function authorize(): bool
//     {
//         return true; 
//     }

//     public function rules(): array
//     {
//         return [
//             'tanggal'    => 'sometimes|date',
//             'jam_masuk'  => 'nullable|date_format:H:i',
//             'jam_keluar' => 'nullable|date_format:H:i|after:jam_masuk',
//             'keterangan' => 'nullable|string|max:255',
//             'status'     => 'nullable|in:hadir,izin,sakit,alfa',
//         ];
//     }

//     public function messages(): array
//     {
//         return [
//             'tanggal.date'         => 'Tanggal absensi tidak valid',
//             'jam_masuk.date_format' => 'Jam masuk harus dalam format HH:MM',
//             'jam_keluar.date_format' => 'Jam keluar harus dalam format HH:MM',
//             'jam_keluar.after'      => 'Jam keluar harus lebih besar dari jam masuk',
//             'status.in'             => 'Status hanya boleh: hadir, izin, sakit, atau alfa',
//         ];
//     }
// } -->
