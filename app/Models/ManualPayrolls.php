<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ManualPayrolls extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'payroll_manual';
    protected $fillable=[
        'value',
        'keterangan',
        'type',
        'employee_id',
        'is_active',
        'month_periode',
    ];

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
