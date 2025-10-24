<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pinjaman extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'pinjaman';
    protected $fillable = [
        'employee_id',
        'jumlah_pinjaman_awal',
        'bunga',
        'banyak_cicilan',
        'jumlah_cicilan',
        'cicilan',
        'jumlah_pinjaman_terbayar',
        'status',
        'jenis_pinjaman',
    ];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id', 'user_id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
