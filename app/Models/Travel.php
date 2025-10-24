<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Travel extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'travel';
    protected $fillable = [
        'travel_cat_id',
        'nama_travel',
        'nama_employee',
        'travel_objection',
        'travel_objection_detail',
        'tgl_mulai',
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
