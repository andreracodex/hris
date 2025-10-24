<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Department extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'nama_department',
        'is_produksi',
        'is_active',
        'created_by',
    ];

    public function employee()
    {
        return $this->hasOne(Employee::class, 'fk_department_id', 'id');
    }

    public function coc()
    {
        return $this->hasOne(CostCenter::class, 'cost_center_id', 'id');
    }

    public function divisi()
    {
        return $this->hasMany(Division::class, 'id', 'department_id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
