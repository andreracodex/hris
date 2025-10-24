<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class GroupPm extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable=[
        'name_group',
        'code',
    ];
    protected $table= 'group_pm';
    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function divisi()
    {
        return $this->hasMany(Division::class, 'id', 'group_pm');
    }

}
