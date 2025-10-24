<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class TrainingCategory extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'training_category';
    protected $fillable = [
        'name',
        'training_code',
        'is_active',
    ];

    public function train()
    {
        return $this->hasMany(Training::class, 'id', 'training_cat_id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
