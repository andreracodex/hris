<?php

namespace App\Http\Resources;

use App\Models\Employee;
use App\Models\JadwalShift;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class JadwalDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $timestamp = strtotime("first day of");
        $timestamp2 = strtotime("last day of");
        $from =  date("Y-m-d", $timestamp);
        $to =  date("Y-m-d", $timestamp2);
        
        $user = Auth::user();
        $emp = Employee::where('user_id', $user->id)->first();

        $jadwals = JadwalShift::select('jadwal_shift.id', 
                                        'jadwal_shift.fk_finger', 
                                        'jadwal_shift.jadwal_masuk', 
                                        'jadwal_shift.masuk_jam', 
                                        'jadwal_shift.jadwal_pulang', 
                                        'jadwal_shift.pulang_jam', 
                                        'jadwal_shift.flag',
                                        'jadwal_shift.check', 
                                        'employees.nik',
                                        'employees.user_id',
                                        'employees.fk_department_id',
                                        'users.name',
                                        'departments.nama_department')
                                ->leftJoin('employees', 'employees.fingerprint_id', '=', 'jadwal_shift.fk_finger')
                                ->leftJoin('users', 'users.id', '=', 'employees.user_id')
                                ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                                ->whereBetween('jadwal_shift.jadwal_masuk',[$from, $to])
                                ->where('jadwal_shift.fk_finger', '=', $emp->fingerprint_id)
                                ->orderBy('jadwal_shift.jadwal_masuk', 'ASC')
                                ->get();

        foreach ($jadwals as $key => $jadwal){
            setlocale(LC_ALL, 'ID');
            $date = Carbon::parse($jadwal->jadwal_masuk)->locale('id');
            $date->settings(['formatFunction' => 'translatedFormat']);
            $isi['emp_jadwal'][$key] = [
                'jadwal_id' => $jadwal->id,
                'fingerprint' => $jadwal->fk_finger,
                'hari' => $date->format('l'),
                'bulan' => Carbon::parse($jadwal->jadwal_masuk)->format("M"),
                'tgl' => Carbon::parse($jadwal->jadwal_masuk)->format("d"),
                'jadwal_masuk' => Carbon::parse($jadwal->jadwal_masuk)->format("d/M/Y H:i"),
                'masuk' => Carbon::parse($jadwal->masuk_jam)->format("d/M/Y H:i"),
                'jadwal_pulang' => Carbon::parse($jadwal->jadwal_pulang)->format("d/M/Y H:i"),
                'pulang' => Carbon::parse($jadwal->pulang_jam)->format("d/M/Y H:i"),
                'flag' => $jadwal->flag,
                'check' => $jadwal->check,
                'nik' => $jadwal->nik,
                'name' => $jadwal->name,
                'departments' => $jadwal->nama_department,
            ];
        }
        return $isi['emp_jadwal'];
    }
}
