<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks'; // Pastikan ini sesuai dengan nama tabel
    protected $primaryKey = 'id'; // Default, bisa dihilangkan jika 'id'
    // public $timestamps = true; // Default true, bisa dihilangkan jika ada created_at/updated_at

    protected $fillable = [
        'sertifikat_pkl_id',
        'assigned_by',
        'title',
        'description',
        'due_date',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke siswa penerima tugas
    public function recipientStudent()
    {
        return $this->belongsTo(SertifikatPKL::class, 'sertifikat_pkl_id', 'id_sertifikat');
    }

    // Relasi ke pengguna (mentor/admin) yang menetapkan tugas
    public function assignedByUser()
    {
        return $this->belongsTo(User::class, 'assigned_by', 'id');
    }
}
