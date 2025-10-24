<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogActivity extends Model
{
    use HasFactory;
    protected $table= 'logs_activty_finger';
    protected $fillable = [
        'log_machine',
        'log_time',
        'log_type',
    ];
}
