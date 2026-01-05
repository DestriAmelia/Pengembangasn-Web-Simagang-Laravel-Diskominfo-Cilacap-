<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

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

    // 🔑 Mapping password ke kolom "pass"
    public function getAuthPassword()
    {
        return $this->pass;
    }

    // Relasi ke izin
    public function izins()
    {
        return $this->hasMany(Izin::class, 'user_id');
    }

    //relasi ke sertifikat
    // public function sertifikat()
    // {
    //     return $this->hasOne(SertifikatPKL::class, 'created_id', 'id');
    // }
//     public function sertifikatPKL()
// {
//     return $this->belongsTo(SertifikatPKL::class, 'id_sertifikat', 'id_sertifikat');
// }
public function sertifikat()
{
    return $this->hasOne(SertifikatPKL::class, 'user_id', 'id');
}




}
