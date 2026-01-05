<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Login extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'tbl_login';
    protected $primaryKey = 'id';
    public $timestamps = false; // tabel tbl_login memang biasanya tanpa timestamps

    protected $fillable = [
        'username',
        'pass',
        'role',
        'id_sertifikat',
        'aprove_pembimbing',
    ];


    protected $hidden = [
        'pass',
        'remember_token',
    ];

    /**
     * Override agar Auth pakai kolom "pass" bukan "password"
     */
    public function getAuthPassword()
    {
        return $this->pass;
    }

    /**
     * Relasi ke absensi
     */
    // public function absensis()
    // {
    //     return $this->hasMany(Absensi::class, 'user_id');
    // }
    
    /**
     * Relasi ke izin
     */
    // public function izin()
    // {
    //     return $this->hasMany(Izin::class, 'user_id');
    // }

    // relasi ke table sertifikat

public function sertifikat()
{
    return $this->belongsTo(SertifikatPKL::class, 'id_sertifikat', 'id_sertifikat');
}

}
