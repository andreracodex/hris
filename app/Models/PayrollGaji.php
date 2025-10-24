<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PayrollGaji extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'payroll_gaji';
    protected $fillable=[
        'id',
        'payroll_id',
        'employee_id',
        'department_id',
        'benefit_id',
        'pinjaman_id',
        'salary',
        'amount',
        'allowance',
        'deduction',
        'manual_deduction',
        'manual_benefits',
        'final_sallary',
        'cost_center',
        'koperasi',
        'denda',
        'perusahaan',
        'pph',
        'payroll_stat',
        'att_total',
        'potongan_tunjangan',
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class,'payroll_id', 'id');
    }

    public function usersname()
    {
        return $this->belongsTo(User::class,'employee_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class,'employee_id', 'user_id');
    }

    public function benefit()
    {
        return $this->belongsTo(Benefits::class,'employee_id', 'fk_pegawai');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
