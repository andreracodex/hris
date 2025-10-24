<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class TrainingEmployee extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'training_employee';
    protected $fillable = [
        'employee_id',
        'fk_training',
        'training_start',
        'training_end',
        'status',
    ];

    public function emplview()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function empltrain()
    {
        return $this->belongsTo(Training::class, 'fk_training', 'id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
