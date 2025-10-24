<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CostCenter extends Model
{
    use HasFactory;
    protected $table = 'cost_center';
    protected $fillable =[
        'cost_center_id',
        'cost_center_code',
        'created_by',
    ];

}
