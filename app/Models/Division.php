<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Division extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'department_id',
        'nama_divisions',
        'is_active',
        'cost_center_code',
        'created_by',
        'group_pm',
    ];

    public function departement()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function groupm()
    {
        return $this->belongsTo(GroupPm::class, 'group_pm', 'id');
    }

    public function section()
    {
        return $this->hasMany(Section::class, 'id', 'section_id');
    }

    public function employee(){
        return $this->hasOne(Employee::class, 'id', 'fk_divisi');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
