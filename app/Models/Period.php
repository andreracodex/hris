<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Period extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'payroll_period';
    protected $fillable = [
        'id',
        'period_name',
        'period_start',
        'period_end',
        'period_send',
        'is_active',
    ];

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
