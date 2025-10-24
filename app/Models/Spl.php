<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Spl extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'spl';
    protected $fillable=[
        'employee_id',
        'department_id',
        'spl_create_date',
        'spl_start',
        'spl_end',
        'keterangan',
        'kabag_br_code',
        'kabag_aproved_date',
        'manager_br_code',
        'manager_aproved_date',
        'personalia_br_code',
        'amount',
        'jumlah_jam',
        'type_lembur',
        'keterangan',
        'spl_status',
        'spl_option',
        'is_active',
        'l1',
        'l2',
        'division_id'

    ];

    public function splemp()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'user_id');
    }

    public function sploption()
    {
        return $this->belongsTo(SplOption::class, 'spl_option', 'id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
