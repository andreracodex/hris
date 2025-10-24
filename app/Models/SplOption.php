<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SplOption extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'spl_option';
    protected $fillable=[
        'keterangan',
        'is_active',
    ];

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
