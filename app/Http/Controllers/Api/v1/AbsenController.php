<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Http\Resources\AbsenResource;
use App\Models\Employee;
use App\Models\JadwalShift;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return [
            "info" => "Format Cari Absen : BM<spasi>ABSEN<spasi>NIK",
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //$from = '2023-01-01'; // untuk test
        //$to = '2023-01-11';
        $to = date('Y-m-d');
        $from = date('Y-m-d', strtotime('-7 days'));
        $start = Carbon::createFromFormat('Y-m-d H:i:s', $from. '00:00:00')->format('Y-m-d'); // untuk test
        $end = Carbon::createFromFormat('Y-m-d H:i:s', $to. '23:59:59')->format('Y-m-d'); // untuk test
    

        $chek = Employee::where('nik', $id)->first();
        if($chek != null){
            $isi = AbsenResource::collection(
                        JadwalShift::select('jadwal_shift.id', 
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
                        'departments.nama_department',
                        'divisions.nama_divisions')
                ->leftJoin('employees', 'employees.fingerprint_id', '=', 'jadwal_shift.fk_finger')
                ->leftJoin('users', 'users.id', '=', 'employees.user_id')
                ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                ->leftJoin('divisions', 'divisions.id', '=', 'employees.fk_divisi')
                ->whereBetween('jadwal_shift.jadwal_masuk',[$from, $to])
                ->where('employees.nik', '=', $chek->nik)
                ->where('jadwal_shift.min_jam', '!=', 0)
                ->orderBy('jadwal_shift.jadwal_masuk', 'ASC')
                ->get()
            );

            // dd($isi);

            foreach ($isi as $key => $jadwal){
                if($jadwal->check == 1){
                    $result = 'Alpha';
                }elseif($jadwal->check == 2){
                    $result = 'Check';
                }elseif($jadwal->check == 3){
                    $result = 'Libur';
                }elseif($jadwal->check == 4){
                    $result = 'Non Clock';
                    // Space
                }elseif($jadwal->flag == 0){
                    $result = 'OK';
                }elseif($jadwal->flag == 4){
                    $result = 'Sakit';
                }elseif($jadwal->flag == 5){
                    $result = 'Ijin';
                }elseif($jadwal->flag == 6){
                    $result = 'Cuti Khusus';
                }elseif($jadwal->flag == 7){
                    $result = 'Cuti Tahunan';
                }elseif($jadwal->flag == 8){
                    $result = 'Libur P(EOC)';
                }elseif($jadwal->flag == 9){
                    $result = 'Terlambat';
                }elseif($jadwal->flag == 10){
                    $result = 'Pulang Cepat';
                }elseif($jadwal->flag == 10){
                    $result = 'Over Day';
                }elseif($jadwal->flag == 10){
                    $result = 'Tukar Jam';
                }elseif($jadwal->flag == 13){
                    $result = 'Libur';
                }

                $datae['data'][$key] = [
                    

                    'tanggal' => Carbon::parse($jadwal->jadwal_masuk)->format("d/F/Y"),
                    'jadwal_masuk' => Carbon::parse($jadwal->jadwal_masuk)->format("d/M/Y H:i"),
                    'masuk_jam' => $jadwal->masuk_jam == null ? '-' : Carbon::parse($jadwal->masuk_jam)->format("d/M/Y - H:i"),
                    'jadwal_pulang' => Carbon::parse($jadwal->jadwal_pulang)->format("d/M/Y H:i"),
                    'pulang_jam' => $jadwal->pulang_jam == null ? '-' : Carbon::parse($jadwal->pulang_jam)->format("d/M/Y - H:i"),
                    'check' => $jadwal->flag == 0 ? 'OK' : $result,
                    'nik' => $jadwal->nik,
                    'name' => $jadwal->name,
                    'department' => $jadwal->nama_department,
                    'divisi' => $jadwal->nama_divisions,
                ];
            }
            
            $checks = JadwalShift::select(
                                    'employees.nik',
                                    'jadwal_shift.min_jam',
                                    'jadwal_shift.jadwal_masuk',
                                )
                                ->leftJoin('employees', 'employees.fingerprint_id', '=', 'jadwal_shift.fk_finger')
                                ->where('jadwal_shift.min_jam', '!=', 0)
                                ->where('employees.nik', '=', $chek->nik)
                                ->whereBetween('jadwal_shift.jadwal_masuk', [$start, $end])->first();

            if(is_null($checks)){
                return responapi::error([
                    'message' => 'Jadwal Kosong / Belum Kalkulasi',
                ],'Bad Request', 401);
            }else{
                return $datae;
            }

        }else{
            return responapi::error([
                'message' => 'NIK Not Found',
            ],'Bad Requesrt', 401);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
