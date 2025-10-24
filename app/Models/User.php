<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, LogsActivity;

    public $timestamps = TRUE;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    // public function generateToken()
    // {
    //     $this->api_token = Str::random(60);
    //     $this->save();

    //     return $this->api_token;
    // }

    protected $fillable = [
        'id',
        'name',
        'last_name',
        'email',
        'password',
        'role',
        'is_active',
        'social_id',
        'social_type',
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
        'remember_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Employee
    public function employee(){
        return $this->hasOne(Employee::class, 'id', 'user_id');
    }

    public function usercon(){
        return $this->belongsTo(Contract::class, 'id', 'employee_id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
