<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Contract extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable =[
        'employee_id',
        'start_contract',
        'end_contract',
        'old_nik',
        'keterangan',
        'status_kontrak',
        'old_finger',
    ];

    public function contract()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'user_id');
    }

    public function users()
    {
        return $this->hasOne(User::class, 'employee_id', 'id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
