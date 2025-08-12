<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tbl_login';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'pass',
        'role',
        'id_sertifikat', 
    ];

    protected $hidden = [
        'pass',
        'remember_token',
    ];

    // Mapping password field ke kolom 'pass'
    public function getAuthPassword()
    {
        return $this->pass;
    }

    // Relasi ke tabel sertifikat berdasarkan foreign key id_sertifikat
    public function sertifikat()
    {
        return $this->belongsTo(SertifikatPKL::class, 'id_sertifikat', 'id_sertifikat');
    }

    // Cek role
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}
