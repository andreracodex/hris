<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Pajak extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=[
        'nama',
        'value',
    ];
    protected $table= 'pajak';

}
