<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Training extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'trainings';
    protected $fillable = [
        'training_cat_id',
        'nama_training',
        'nama_trainer',
        'training_option',
        'tgl_pelaksanaan',
        'tgl_selesai',
        'is_active',
        'created_by',
    ];

    public function categorytrain()
    {
        return $this->belongsTo(TrainingCategory::class, 'training_cat_id', 'id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
