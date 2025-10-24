<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Recruitment extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'recruitments';
    protected $fillable = [
        'name',
        'last_name',
        'email',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'nomor_ktp',
        'provinsi_ktp',
        'kabupaten_ktp',
        'kecamatan_ktp',
        'kelurahan_ktp',
        'desa_ktp',
        'rw_ktp',
        'rt_ktp',
        'dusun',
        'alamat_ktp',
        'jenis_kelamin_ktp',
        'image_ktp',
        'path',
        'real_path',
        'pendidikan',
        'pendidikan_keterangan',
        'nomor_telepon_1',
        'nomor_telepon_2',
        'alamat_domisili',
        'keterangan',
    ];

    public function recruitdetails(){
        return $this->belongsTo(RecruitmentDetail::class, 'id', 'recruit_id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
