<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Budgets extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'budget';
    protected $fillable=[
        'fk_pegawai',
        'fk_divisi',
        'keterangan',
        'date_budget',
        'hours_first',
        'hours_two',
        'sum_l1',
        'sum_l2',
        'is_active',
        'status',
        'type_budget',
    ];

    public function budgetsemp()
    {
        return $this->belongsTo(Employee::class, 'fk_pegawai', 'user_id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
