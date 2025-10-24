<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class KalenderKerja extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table= 'kalender_kerja';
    protected $fillable = [
        'id',
        'head',
        'kalender_date',
        'keterangan',
        'status',
        'all_day',
        'finger_id',
    ];

    public $incrementing = true;

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
