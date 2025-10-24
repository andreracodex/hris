<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SettingsFinger extends Model
{
    use HasFactory, SoftDeletes;
    protected $table= 'settings_finger';

    protected $fillable = [
        'ip',
        'port',
        'TerminalID',
        'user_finger',
        'password',
        'keterangan',
    ];
}
