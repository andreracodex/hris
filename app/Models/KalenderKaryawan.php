<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class KalenderKaryawan extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table= 'kalender_karyawan';
    protected $fillable = [
        'id',
        'finger_print',
        'is_active',
        'kalender_date',
        'status',
        'keterangan',
    ];

    public $incrementing = true;

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
