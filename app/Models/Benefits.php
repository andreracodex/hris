<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Benefits extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;
    protected $table = 'employee_benefits';
    protected $fillable = [
        'fk_pegawai',
        'fk_status_payment',
        'fk_kelompok_costing',
        'fk_bank',
        'gaji_pokok',
        'gaji_tunjangan',
        'nomor_rekening',
        'nomor_npwp',
        'npwp_status',
        'jumlah_anak',
        'status_pernikahan',
        'bpjs',
        'bpjs_opsi',
        'bpjs_stat',
        'bpjs_date',
        'jamsostek',
        'jamsostek_opsi',
        'jamsostek_stat',
        'jamsostek_date',
        'pph',
        'pph_status',
        'tabungan_kop_state',
        'uang_makan',
        'uang_transport',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'fk_pegawai', 'user_id');
    }

    public function users(){
        return $this->belongsTo(User::class, 'fk_pegawai', 'id');
    }

    public function mbank()
    {
        return $this->belongsTo(Bank::class, 'fk_bank', 'id');
    }

    public function statuspay(){
        return $this->belongsTo(PayrollMethod::class, 'fk_status_payment', 'id');
    }

    public function  getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

}
