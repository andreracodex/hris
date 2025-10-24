<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RecruitmentDetail extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'recruitments_details';
    protected $fillable = [
        'recruit_id',
        'company_name',
        'working_period_start',
        'working_period_end',
        'duties',
        'duties_explanation',
        'suppervisor',
    ];

    public function recruit(){
        return $this->belongsTo(Recruitment::class, 'recruit_id', 'id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
