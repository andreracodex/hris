<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JadwalShift extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table= 'jadwal_shift';
    protected $fillable = [
        'fk_finger',
        'user_id',
        'jadwal_masuk',
        'masuk_jam',
        'jadwal_pulang',
        'pulang_jam',
        'min_jam',
        'min_menit',
        'terlambat',
        'perbedaan',
        'standar_jam',
        'check',
        'flag',
        'potongan',
        'harian',
        'shift',
        'keterangan',
    ];

    public $incrementing = true;

    public function getRouteKeyName()
    {
        return 'fk_finger';
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function employ()
    {
        return $this->belongsTo(Employee::class, 'user_id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

}
