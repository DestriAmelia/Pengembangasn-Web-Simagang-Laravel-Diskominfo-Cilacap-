<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SertifikatPKL extends Model
{
    use HasFactory;

    protected $table = 'tbl_sertifikat_pkl';
    protected $primaryKey = 'id_sertifikat';
    public $timestamps = false;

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

    // Mutators untuk memastikan format tanggal yang benar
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

    // Accessors untuk format tampilan
    public function getTglLahirFormattedAttribute()
    {
        return $this->tgl_lahir ? $this->tgl_lahir->format('d-m-Y') : '';
    }

    public function getTglMulaiFormattedAttribute()
    {
        return $this->tgl_mulai ? $this->tgl_mulai->format('d-m-Y') : '';
    }

    public function getTglSelesaiFormattedAttribute()
    {
        return $this->tgl_selesai ? $this->tgl_selesai->format('d-m-Y') : '';
    }

    public function getTglSertifikatFormattedAttribute()
    {
        return $this->tgl_sertifikat ? $this->tgl_sertifikat->format('d-m-Y') : '';
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_id', 'id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'username', 'nim_nis')
                    ->where('role', 'siswa');
    }

    public function userBySertifikat()
    {
        return $this->hasOne(User::class, 'id_sertifikat', 'id_sertifikat');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'id_sertifikat', 'id_sertifikat');
    }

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

    public function scopeByBidang($query, $bidang)
    {
        return $query->where('bidang', $bidang);
    }

    public function scopeBySekolah($query, $sekolah)
    {
        return $query->where('asal_sekolah', 'LIKE', '%' . $sekolah . '%');
    }

    public function scopeAktif($query)
    {
        return $query->where('sts_diambil', 0)
                    ->where('tgl_selesai', '>=', now());
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama_lengkap', 'LIKE', '%' . $search . '%')
              ->orWhere('asal_sekolah', 'LIKE', '%' . $search . '%')
              ->orWhere('bidang', 'LIKE', '%' . $search . '%')
              ->orWhere('nim_nis', 'LIKE', '%' . $search . '%')
              ->orWhere('jurusan', 'LIKE', '%' . $search . '%');
        });
    }

    public function isDiambil()
    {
        return $this->sts_diambil == 1;
    }

    public function isApprovePembimbing()
    {
        return $this->aprove_pembimbing == 1;
    }

    public function isApproveKadis()
    {
        return $this->approve_kadis == 1;
    }

    public function isAktif()
    {
        return $this->tgl_selesai >= now() && $this->sts_diambil == 0;
    }

    public function getStatusAttribute()
    {
        if ($this->sts_diambil == 1) {
            return 'Sudah Diambil';
        } elseif ($this->tgl_selesai < now()) {
            return 'Selesai';
        } elseif ($this->tgl_mulai > now()) {
            return 'Belum Mulai';
        } else {
            return 'Sedang Berjalan';
        }
    }

    public function getStatusPembimbingAttribute()
    {
        return $this->aprove_pembimbing == 1 ? 'Sudah Approve' : 'Belum Approve';
    }

    public function getStatusKadisAttribute()
    {
        return $this->approve_kadis == 1 ? 'Sudah Approve' : 'Belum Approve';
    }

    protected static function boot()
    {
        parent::boot();

        // Event ketika data dibuat
        static::creating(function ($model) {
            // Auto-generate nomor sertifikat jika kosong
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
}