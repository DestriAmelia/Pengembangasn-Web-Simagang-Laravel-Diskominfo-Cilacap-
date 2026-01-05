<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class SertifikatPKL extends Model
{
    use HasApiTokens, HasFactory;

    protected $table = 'tbl_sertifikat_pkl';
    protected $primaryKey = 'id_sertifikat';

    // MATIKAN timestamps supaya Laravel tidak mencari updated_at/created_at
    public $timestamps = false;

    // Jika id bukan auto increment
    public $incrementing = true;

    protected $fillable = [
        'nama_lengkap',
        'asal_sekolah',
        'nim_nis',
        'tempat_lahir',
        'tgl_lahir',
        'jurusan',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_sertifikat',
        'nm_pembimbing',
        'nik_pembimbing',
        'jabatan_pembimbing',
        'bidang',
        'no_sertifikat',
        'nm_kadis',
        'nip_kadis',
        'aprove_pembimbing',
        'approve_kadis',
        'sts_diambil',
        'created_id'
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
        'tgl_sertifikat' => 'date',
        'aprove_pembimbing' => 'integer',
        'approve_kadis' => 'integer',
        'sts_diambil' => 'integer',
        'created_id' => 'integer'
    ];

    // Mutators: memastikan format tanggal benar saat di-set
    public function setTglLahirAttribute($value)
    {
        $this->attributes['tgl_lahir'] = $value ? date('Y-m-d', strtotime($value)) : null;
    }

    public function setTglMulaiAttribute($value)
    {
        $this->attributes['tgl_mulai'] = $value ? date('Y-m-d', strtotime($value)) : null;
    }

    public function setTglSelesaiAttribute($value)
    {
        $this->attributes['tgl_selesai'] = $value ? date('Y-m-d', strtotime($value)) : null;
    }

    public function setTglSertifikatAttribute($value)
    {
        $this->attributes['tgl_sertifikat'] = $value ? date('Y-m-d', strtotime($value)) : null;
    }

    // Relasi
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_id', 'id');
    }

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'nim_nis', 'username');
    // }
      public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'id_sertifikat', 'id_sertifikat');
    }

    // Scopes
    public function scopeDiambil($query)
    {
        return $query->where('sts_diambil', 1);
    }

    public function scopeBelumDiambil($query)
    {
        return $query->where('sts_diambil', 0);
    }

    public function scopeApprovePembimbing($query)
    {
        return $query->where('aprove_pembimbing', 1);
    }

    public function scopeApproveKadis($query)
    {
        return $query->where('approve_kadis', 1);
    }

    public function scopeAktif($query)
    {
        return $query->where('sts_diambil', 0)
                     ->where('tgl_selesai', '>=', now());
    }

    // Boot: generate nomor sertifikat otomatis saat creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->no_sertifikat)) {
                $model->no_sertifikat = self::generateNoSertifikat();
            }
        });
    }

    public static function generateNoSertifikat()
    {
        $year = date('Y');
        $month = date('m');
        $lastNumber = self::whereYear('tgl_sertifikat', $year)
                         ->whereMonth('tgl_sertifikat', $month)
                         ->count();
        
        $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        return "PKL/{$year}/{$month}/{$nextNumber}";
    }

    // relasi ke login
    public function login()
{
    return $this->hasOne(Login::class, 'id_sertifikat', 'id_sertifikat');
}

}
