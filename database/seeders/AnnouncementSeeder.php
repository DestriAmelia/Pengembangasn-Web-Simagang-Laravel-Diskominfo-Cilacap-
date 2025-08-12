<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\User;
use Carbon\Carbon;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada user untuk dijadikan creator
        $adminUser = User::where('role', 'admin')->first() ?? User::first();
        
        if (!$adminUser) {
            // Jika tidak ada user, buat user dummy
            $adminUser = User::create([
                'name' => 'Admin SIMGANG',
                'email' => 'admin@simgang.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        $announcements = [
            [
                'title' => 'Pendaftaran Magang Batch 3 Dibuka',
                'content' => 'Pendaftaran magang untuk batch 3 tahun 2025 telah dibuka. Siswa dapat mendaftar melalui sistem mulai tanggal 5 Juli 2025. Kuota terbatas untuk 30 siswa per bidang.

Syarat pendaftaran:
1. Surat pengantar dari sekolah
2. CV dan portfolio
3. Surat pernyataan kesanggupan
4. Fotokopi kartu identitas

Untuk informasi lebih lanjut, silakan hubungi bagian administrasi atau kunjungi website resmi kami.',
                'type' => 'info',
                'published_at' => Carbon::now()->subDays(2),
                'is_active' => true,
                'user_id' => $adminUser->id,
            ],
            [
                'title' => 'Perubahan Jadwal Orientasi Magang',
                'content' => 'Jadwal orientasi magang batch 2 diundur dari tanggal 10 Juli menjadi 15 Juli 2025. Perubahan ini dilakukan untuk memberikan waktu persiapan yang lebih baik.

Detail perubahan:
- Tanggal lama: 10 Juli 2025
- Tanggal baru: 15 Juli 2025
- Waktu: 08:00 - 16:00 WIB
- Tempat: Aula Dinas Kominfo Kabupaten Cilacap

Harap catat perubahan ini dan informasikan kepada siswa yang bersangkutan. Terima kasih atas perhatiannya.',
                'type' => 'warning',
                'published_at' => Carbon::now()->subDays(5),
                'is_active' => true,
                'user_id' => $adminUser->id,
            ],
            [
                'title' => 'Sertifikat Magang Batch 1 Telah Siap',
                'content' => 'Sertifikat untuk siswa magang batch 1 telah selesai dicetak dan siap untuk diambil. Pengambilan dapat dilakukan di kantor Dinas Komunikasi dan Informatika Kabupaten Cilacap.

Informasi pengambilan:
- Waktu: Senin - Jumat, 08:00 - 15:00 WIB
- Tempat: Bagian Administrasi, Lantai 1
- Dokumen yang perlu dibawa: KTP/Kartu Pelajar
- Batas waktu pengambilan: 30 hari dari tanggal pengumuman

Selamat untuk para siswa yang telah menyelesaikan program magang dengan baik!',
                'type' => 'success',
                'published_at' => Carbon::now()->subDays(7),
                'is_active' => true,
                'user_id' => $adminUser->id,
            ],
            [
                'title' => 'Pemeliharaan Sistem SIMGANG',
                'content' => 'Sistem SIMGANG akan mengalami pemeliharaan rutin pada tanggal 20 Juli 2025. Selama pemeliharaan, sistem akan tidak dapat diakses sementara waktu.

Jadwal pemeliharaan:
- Tanggal: 20 Juli 2025
- Waktu: 02:00 - 06:00 WIB
- Estimasi downtime: 4 jam

Mohon maaf atas ketidaknyamanan yang mungkin terjadi. Pastikan untuk menyimpan pekerjaan Anda sebelum waktu pemeliharaan dimulai.',
                'type' => 'danger',
                'published_at' => Carbon::now()->subDays(1),
                'is_active' => true,
                'user_id' => $adminUser->id,
            ],
            [
                'title' => 'Workshop Pengembangan Skill Digital',
                'content' => 'Dinas Kominfo Kabupaten Cilacap akan mengadakan workshop pengembangan skill digital untuk siswa magang. Workshop ini bertujuan untuk meningkatkan kompetensi digital para peserta magang.

Materi workshop:
1. Desain Grafis dengan Adobe Creative Suite
2. Pemrograman Web Dasar
3. Social Media Marketing
4. Data Analysis dengan Excel
5. Cybersecurity Awareness

Pendaftaran dibuka untuk semua siswa magang aktif. Kuota terbatas!',
                'type' => 'info',
                'published_at' => Carbon::now()->addDays(3),
                'is_active' => true,
                'user_id' => $adminUser->id,
            ],
            [
                'title' => 'Evaluasi Kinerja Siswa Magang',
                'content' => 'Evaluasi kinerja siswa magang akan dilaksanakan pada minggu ketiga setiap bulan. Evaluasi ini bertujuan untuk memantau progress dan memberikan feedback yang konstruktif.

Komponen evaluasi:
- Kedisiplinan dan kehadiran (25%)
- Kualitas pekerjaan (30%)
- Kemampuan komunikasi (20%)
- Inisiatif dan kreativitas (25%)

Hasil evaluasi akan digunakan sebagai bahan pertimbangan untuk penilaian akhir dan rekomendasi.',
                'type' => 'info',
                'published_at' => Carbon::now()->subDays(10),
                'is_active' => false,
                'user_id' => $adminUser->id,
            ],
            [
                'title' => 'Protokol Kesehatan di Lingkungan Kerja',
                'content' => 'Mengingat pentingnya menjaga kesehatan di lingkungan kerja, berikut adalah protokol kesehatan yang harus dipatuhi oleh semua siswa magang:

1. Wajib menggunakan masker selama di area kerja
2. Mencuci tangan secara rutin
3. Menjaga jarak minimal 1 meter dengan rekan kerja
4. Tidak masuk kerja jika merasa tidak sehat
5. Melaporkan kondisi kesehatan kepada supervisor

Pelanggaran terhadap protokol kesehatan akan mendapat teguran dan dapat berpengaruh pada penilaian.',
                'type' => 'warning',
                'published_at' => Carbon::now()->subDays(15),
                'is_active' => true,
                'user_id' => $adminUser->id,
            ],
            [
                'title' => 'Kompetisi Inovasi Digital Siswa Magang',
                'content' => 'Dalam rangka mendorong kreativitas dan inovasi, Dinas Kominfo mengadakan kompetisi inovasi digital untuk siswa magang. 

Kategori kompetisi:
- Aplikasi Mobile
- Website Inovatif
- Desain UI/UX
- Konten Digital Kreatif

Hadiah menarik menanti para pemenang! Total hadiah senilai Rp 15.000.000,-

Pendaftaran dibuka hingga 25 Juli 2025. Jangan lewatkan kesempatan emas ini!',
                'type' => 'success',
                'published_at' => Carbon::now()->addDays(1),
                'is_active' => true,
                'user_id' => $adminUser->id,
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }

        $this->command->info('Berhasil membuat ' . count($announcements) . ' data dummy pengumuman.');
    }
}