<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAbsensiPegawai extends Model
{
    use HasFactory;
    protected $table= 'log_absensi_pegawai';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uid',
        'name',
        'fingerprint_id',
        'verify_mode',
        'waktu_check_log',
        'status_check_log',
        'group_check_log',
        'flag_log',
    ];
}
