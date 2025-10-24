<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Accident extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'accident';
    protected $fillable = [
        'id',
        'tanggal',
        'time',
        'korban',
        'saksi',
        'corrective',
        'jabatan',
        'umur',
        'department_id',
        'lokasi',
        'kronologi',
        'injured',
        'placed',
        'is_active',
    ];

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
