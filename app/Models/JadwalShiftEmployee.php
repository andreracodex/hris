<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JadwalShiftEmployee extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table= 'jadwal_shift_employee';
    protected $fillable = [
        'nama',
        'start_kerja',
        'end_kerja',
        'is_active',
        'keterangan',
        'group',
        'total_jam',
        'jam_kerja',
    ];

    public $incrementing = true;



    public function employ()
    {
        return $this->hasMany(Employee::class, 'id', 'fk_jadwal');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
