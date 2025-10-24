<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Payroll extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'payroll';
    protected $fillable=[
        'slip_keterangan',
        'date_start',
        'date_end',
        'jumlah_slip',
    ];

    public function payroll_gaji()
    {
        return $this->belongsToMany(PayrollGaji::class, 'id', 'payroll_id');
    }

    public function employee()
    {
        return $this->belongsToMany(Employee::class, 'payroll_gaji', 'payroll_id', 'payroll_id')->withPivot(['benefit_id', 'L1', 'L2', 'H', 'J', 'cicilan_pinjaman', 'gaji', 'gaji_plus', 'gaji_min', 'total_gaji']);
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
