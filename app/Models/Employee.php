<?php

namespace App\Models;

use Carbon\Traits\Timestamp;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Employee extends Model
{

    use HasFactory, SoftDeletes, LogsActivity;
    public $timestamps = TRUE;

    protected $guarded = [];

    public function getRouteKeyName()
    {
        return 'nik';
    }

    // protected $cast =[
    //     'id' => 'collection'
    // ];

    // User
    public function username(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function brances(){
        return $this->belongsTo(Branch::class, 'branch', 'id');
    }

    // Departement
    public function departments()
    {
        return $this->belongsTo(Department::class, 'fk_department_id');
    }

    public function divisi()
    {
        return $this->belongsTo(Division::class, 'fk_divisi');
    }

    public function benefit(){
        return $this->belongsTo(Benefits::class, 'user_id');
    }

    public function pinjaman(){
        return $this->hasMany(Pinjaman::class, 'user_id', 'employee_id');
    }

    public function shifter(){
        return $this->belongsTo(JadwalShiftEmployee::class, 'fk_jadwal');
    }

    public function slipgaji()
    {
        return $this->belongsToMany(Payroll::class, 'payroll_gaji', 'employee_id', 'payroll_id')->withPivot([
            'payroll_id',
            'employee_id',
            'benefit_id',
            'pinjaman_id',
            'department_id',
        ]);
    }

    public function spl()
    {
        return $this->hasMany(Spl::class, 'user_id', 'employee_id');
    }

    public function jadwalshift()
    {
        return $this->hasMany(JadwalShift::class, 'fingerprint_id', 'fk_finger');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'fk_jabatan', 'id');
    }
}
