<?php

namespace App\Http\Controllers;

use App\Exports\LogPegawaiExport;
use App\Imports\LogPegawaiImport;
use App\Models\Benefits;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\JadwalShiftEmployee;
use App\Models\KalenderKerja;
use App\Models\LogAbsensiPegawai;
use App\Models\Setting;
use App\Models\UserSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class LogController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $log = LogAbsensiPegawai::orderBy('waktu_check_log', 'desc')
                    ->take(10000);

        if ($request->ajax()) {

            return DataTables::of($log)
                ->editColumn('uid', function (LogAbsensiPegawai $Logs) {
                    return $Logs->uid;
                })
                ->editColumn('name', function (LogAbsensiPegawai $Logs) {
                    return $Logs->name;
                })
                ->editColumn('waktu_check_log', function (LogAbsensiPegawai $Logs) {
                    return Carbon::parse($Logs->waktu_check_log)->format('d/m/Y H:i');
                })
                ->editColumn('status_check_log', function (LogAbsensiPegawai $Logs) {
                    return $Logs->status_check_log;
                })
                ->editColumn('fingerprint_id', function (LogAbsensiPegawai $Logs) {
                    return $Logs->fingerprint_id;
                })
                ->editColumn('group_check_log', function (LogAbsensiPegawai $Logs) {
                    return $Logs->group_check_log;
                })
                ->editColumn('created_at', function (LogAbsensiPegawai $Logs) {
                    return Carbon::parse($Logs->created_at)->format('d/m/Y H:i');
                })
                ->editColumn('verify_mode', function (LogAbsensiPegawai $Logs) {
                    if ($Logs->verify_mode == 1) {
                        return "Finger Print";
                    }elseif($Logs->verify_mode == 15){
                        return "Face";
                    }elseif($Logs->verify_mode == 3){
                        return "Password";
                    }else{
                        return "Unknown";
                    }
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.logatt.attandance')
        ->with('log', $log)
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ;
    }

    public function indexnew(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $employee = Employee::all();
        $logs = new JadwalShift();

        $log = JadwalShift::orderBy("masuk_jam", "ASC")->get();

        if($request->input('fingerprint_id') == 0){
            $log = $log->get(1000);
        }else{
            $log = $log->where('fk_finger', $request->fingerprint_id);
        }


         // All
        if($request->input('check') == 0){           
            $log = $log->whereNotNull('check');
        }elseif($request->input('check') == 1){
            // Alpha
            $log = $log->where('check', 0);
        }elseif($request->input('check') == 2){
            // Ok
            $log = $log->where('check', 1);
        }elseif($request->input('check') == 3){
            // Check
            $log = $log->where('check', 2);
        }else{
            // Libur Minggu
            $log = $log->where('check', 3);
        }

        if($request->input('range')){
            $split = explode(" - ", $request->range);
            $start_date = $split[0];
            $end_date = $split[1];
            
            $starts = Carbon::createFromFormat('m/d/Y H:i:s', $start_date.' '."00:00:00".'')->format('Y-m-d H:i:s');
            $ends = Carbon::createFromFormat('m/d/Y H:i:s', $end_date.' '."23:59:59".'')->format('Y-m-d H:i:s');
            // dd($starts, $ends);
            $log = $log->whereBetween('jadwal_masuk', [$starts, $ends]);
            
        }

        if ($request->ajax()) {

            return DataTables::of($log)
                // ->addIndexColumn()
                ->editColumn('id', function (JadwalShift $att) {
                    return $att->id;
                })
                ->editColumn('name', function (JadwalShift $att) {
                    return $att->users->name;
                })
                ->editColumn('shift', function (JadwalShift $att) {
                    return $att->shift;
                })
                ->editColumn('jadwal_masuk', function (JadwalShift $att) {
                    return Carbon::parse($att->jadwal_masuk)->format('d/M/Y');
                })
                ->editColumn('masuk_jam', function (JadwalShift $att) {
                    return Carbon::parse($att->masuk_jam)->format('d/m/Y H:i');
                })
                ->editColumn('pulang_jam', function (JadwalShift $att) {
                    return Carbon::parse($att->pulang_jam)->format('d/m/Y H:i');
                })
                ->editColumn('standart', function (JadwalShift $att) {
                    $a = ((Carbon::parse($att->employ->shifter->start_kerja)->format('H'))."-".(Carbon::parse($att->employ->shifter->end_kerja)->format('H')).'');
                    return $a;
                })
                ->editColumn('check', function (JadwalShift $att) {
                    $value = $att->check;
                    return $value;
                })
                ->editColumn('flag', function (JadwalShift $att) {
                    $value = $att->flag;
                    return $value;
                })
                ->editColumn('flags', function (JadwalShift $att) {
                    $value = $att->check;
                    return $value;
                })
                ->editColumn('standar_jam', function (JadwalShift $att) {
                    $value = $att->standar_jam;
                    return $value;
                })
                ->editColumn('min_jam', function (JadwalShift $att) {
                    $value = round($att->min_jam);
                    return $value;
                })
                ->editColumn('min_menit', function (JadwalShift $att) {
                    $value = round($att->min_menit, 2);
                    return $value;
                })
                ->editColumn('terlambat', function (JadwalShift $att) {
                    $value = $att->terlambat;
                    return $value;
                })
                ->editColumn('terlambat_jam', function (JadwalShift $att) {
                    $value = $att->terlambat/60;
                    return round($value);
                })
                ->editColumn('perbedaan', function (JadwalShift $att) {
                    $value = $att->perbedaan;
                    if($value == 0){
                        return $value;
                    }else{
                        return floor($value);
                    }
                })
                ->editColumn('perbedaan_jam', function (JadwalShift $att) {
                    $value = $att->perbedaan;
                    if($value == 0){
                        return $value;
                    }else{
                        return floor($value/60);
                    }
                })
                ->editColumn('potongan', function (JadwalShift $att) {
                    $value = $att->potongan;
                    if($value == 0){
                        return $value;
                    }else{
                        return rupiah($value);
                    }
                })
                ->editColumn('harian', function (JadwalShift $att) {
                    $value = $att->harian;
                    if($value == 0){
                        return $value;
                    }else{
                        return rupiah($value);
                    }
                })
                ->editColumn('total', function (JadwalShift $att) {
                    $value = ($att->harian-$att->potongan);
                    return rupiah($value);
                })
                ->editColumn('keterangan', function (JadwalShift $att) {
                    $value = $att->keterangan;
                    return $value;
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.schedule.log-schedule')
        ->with('employee', $employee)
        ->with('logs', $logs)
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ;
    }

    public function edit(Request $request){
        try{

            // Real
            $filter_emp = Employee::where('fingerprint_id', $request->fk_finger)->first();
            if($filter_emp->shifter->group == 1){
                // Non Shift

                $non_shift_jadwal = JadwalShiftEmployee::find(1);
                $shift = 1;
                $standar_jam = 8;

                $masuk_jam = Carbon::createFromFormat('d/m/Y H:i', $request->masuk_jam)->format('Y-m-d H:i:s');
                $pulang_jam = Carbon::createFromFormat('d/m/Y H:i', $request->pulang_jam)->format('Y-m-d H:i:s');
                $filter_date_start = Carbon::createFromFormat("d/m/Y H:i", $request->masuk_jam)->format('Y-m-d');
                $keterangan = $request->keterangan;
                
                $jadwal_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->start_kerja)->format('H:i:s').'');
                $jadwal_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->end_kerja)->format('H:i:s').'');
                
                $diff = Carbon::createFromFormat('Y-m-d H:i:s', $pulang_jam);
                $min_menit = $diff->diffInMinutes($jadwal_masuk, true);
                
                $min_jam = ($min_menit/60);
                
                $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                $telat = ((strtotime($jadwal_masuk)-strtotime($masuk_jam))/60);
                $lembur = ((strtotime($jadwal_pulang)-strtotime($pulang_jam))/60);

                $jadwal = JadwalShift::where('id', $request->id)->first();
                $jadwal_format = Carbon::parse($jadwal->masuk_jam)->format('Y-m-d H:i:s');
            
                if($jadwal_format != $masuk_jam){
                    if($telat < 0){
                        // Terlambat
                        $fixed = 0.5;
                        $telats = 0;
                        
                        $telats = abs($telat);
                        if($telats >= 1 && $telats <= 15){
                            var_dump('non potongan');
                            $potongan = 0;
                        }else if($telats > 16 && $telats <= 45){
                            $potongan = (((0.5 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 46 && $telats <= 60){
                            $potongan = (((1 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 61 && $telats <= 90){
                            $potongan = (((1 + $fixed * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 91 && $telats <= 120){
                            $potongan = (((2 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 121 && $telats <= 150){
                            $potongan = (((2 + $fixed * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 151 && $telats <= 180){
                            $potongan = (((3 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 181 && $telats <= 210){
                            $potongan = ((((3 + $fixed) * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 211 && $telats <= 240){
                            $potongan = (((4 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 241 && $telats <= 270){
                            $potongan = ((((4 + $fixed) * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 271 && $telats <= 300){
                            $potongan = (((5 * $ress->gaji_pokok)/30)/7);
                        }else{
                            var_dump('potongan alpha');
                            $potongan = ((1/30) * $ress->gaji_pokok);                       
                        } 
        
                        $hitlembur = $lembur * -1;
                        if($hitlembur >= 60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }
                        
                        $res_awal = substr($non_shift_jadwal->start_kerja, 0, 2);
                        $res_akhir = substr($non_shift_jadwal->end_kerja, 0, 2);
                        
                        if(date('w', strtotime($diff)) == 6) {
                            if($non_shift_jadwal->id == 1){
                                $jadwal_pulang = date_format(date_time_set($diff, $res_akhir-3, 00, 00),'Y-m-d H:i:s');
                                $standar_jam = 5;
                            }
                        }

                        if(isset($ress)){
        
                            $jadwal = JadwalShift::where('id', $request->id)->first();
                            $jadwal->jadwal_masuk = $jadwal_masuk;
                            $jadwal->masuk_jam = $masuk_jam;
                            $jadwal->jadwal_pulang = $jadwal_pulang;
                            $jadwal->pulang_jam = $pulang_jam;
                            $jadwal->standar_jam = $standar_jam;
                            $jadwal->min_menit = $min_menit;
                            $jadwal->min_jam = $min_jam;
                            $jadwal->terlambat = $telat;
                            $jadwal->perbedaan = $hitlembur;
                            $jadwal->potongan = $potongan;
                            $jadwal->flag = 1;
                            $jadwal->shift = $shift;
                            $jadwal->keterangan = $keterangan;
                            $jadwal->save();
            
                            return true;
                        }else{
                            return back()->with('warning', 'Periksa Jam tidak sesuai format');
                        }
                    }else{

                        // Sesuai jadwal tidak telat
                        $hitlembur = $lembur * -1;
                        if($hitlembur>=60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }

                        $potongan = 0;
                        if($hitlembur < 0){

                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $fixed = 0.5;
                            $calc = $hitlembur;

                            $telats = 0;
                            $telats = abs($calc);
                            if($telats >= 1 && $telats <= 15){
                                var_dump('non potongan');
                                $potongan = 0;
                            }else if($telats > 16 && $telats <= 45){
                                $potongan = (((0.5 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 46 && $telats <= 60){
                                $potongan = (((1 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 61 && $telats <= 90){
                                $potongan = (((1 + $fixed * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 91 && $telats <= 120){
                                $potongan = (((2 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 121 && $telats <= 150){
                                $potongan = (((2 + $fixed * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 151 && $telats <= 180){
                                $potongan = (((3 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 181 && $telats <= 210){
                                $potongan = ((((3 + $fixed) * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 211 && $telats <= 240){
                                $potongan = (((4 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 241 && $telats <= 270){
                                $potongan = ((((4 + $fixed) * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 271 && $telats <= 300){
                                $potongan = (((5 * $ress->gaji_pokok)/30)/7);
                            }else{
                                var_dump('potongan alpha');
                                $potongan = ((1/30) * $ress->gaji_pokok);                       
                            } 
                        }
        
                        $jadwal = JadwalShift::where('id', $request->id)->first();
                        if(isset($jadwal)){
                            $jadwal->jadwal_masuk = $jadwal_masuk;
                            $jadwal->masuk_jam = $masuk_jam;
                            $jadwal->jadwal_pulang = $jadwal_pulang;
                            $jadwal->pulang_jam = $pulang_jam;
                            $jadwal->standar_jam = $standar_jam;
                            $jadwal->min_menit = $min_menit;
                            $jadwal->min_jam = $min_jam;
                            $jadwal->terlambat = $telat;
                            $jadwal->perbedaan = $hitlembur;
                            $jadwal->potongan = $potongan;
                            $jadwal->flag = 1;
                            $jadwal->shift = $shift;
                            $jadwal->keterangan = $keterangan;
                            $jadwal->save();
    
                            return true;
                        }else{
                            return back()->with('warning', 'Periksa Jam tidak sesuai format');
                        }
                    }
                }else{
                    $jadwal = JadwalShift::where('id', $request->id)->first();
                    if(isset($jadwal)){

                        if($request->flags == 4){
                            $flag = 4;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 5){
                            $flag = 5;
                            $mass = Carbon::createFromFormat('Y-m-d H:i:s', $masuk_jam);
                            $pull = Carbon::createFromFormat('Y-m-d H:i:s', $pulang_jam);
                            $diff_jam = $mass->diffInHours($pull);
                            $diff_menit = $mass->diffInMinutes($pull);
                            if($diff_jam < 3){

                                $potong = ((1/30) * $ress->gaji_pokok);
                                $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                                $pay = ($hasil_pokok-$potong);
                                $masuk_hit = Carbon::createFromFormat('Y-m-d H:i:s', $jadwal_masuk);
                                $pulang_hit = Carbon::createFromFormat('Y-m-d H:i:s', $jadwal_pulang);

                                $masuk = $masuk_hit->diffInMinutes($pulang_hit);
                                $jadwal->perbedaan = (-$masuk);
                            }else{
                                $potong = ((1/30) * $ress->gaji_pokok);
                                $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                                $pay = ($hasil_pokok-$potong);
                            }
                            
                            $jadwal->min_jam = $diff_jam;
                            $jadwal->min_menit = $diff_menit;

                        }elseif($request->flags == 6){
                            $flag = 6;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 7){
                            $flag = 7;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 8){
                            $flag = 8;
                            $potong = ((1/30) * $ress->gaji_pokok);
                            $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                            $pay = ($hasil_pokok-$potong);
                        }elseif($request->flags == 9){
                            $flag = 9;
                            $potong = $jadwal->potongan;
                            $pay = 0;
                        }elseif($request->flags == 10){
                            // Non Clocking -> Pulang Cepat
                            $flag = 10;
                            $fixed = 0.5;

                            $diff = Carbon::createFromFormat('Y-m-d H:i:s', $pulang_jam);
                            $min_menit = $diff->diffInMinutes($jadwal_pulang, true);
                            $telats = abs($min_menit);

                            if($telats >= 1 && $telats <= 15){
                                $potong = 0;
                            }else if($telats > 16 && $telats <= 45){
                                $potong = (((0.5 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 46 && $telats <= 60){
                                $potong = (((1 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 61 && $telats <= 90){
                                $potong = (((1 + $fixed * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 91 && $telats <= 120){
                                $potong = (((2 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 121 && $telats <= 150){
                                $potong = (((2 + $fixed * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 151 && $telats <= 180){
                                $potong = (((3 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 181 && $telats <= 210){
                                $potong = ((((3 + $fixed) * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 211 && $telats <= 240){
                                $potong = (((4 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 241 && $telats <= 270){
                                $potong = ((((4 + $fixed) * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 271 && $telats <= 300){
                                $potong = (((5 * $ress->gaji_pokok)/30)/7);
                            }else{
                                $potong = ((1/30) * $ress->gaji_pokok);                       
                            } 
                            
                            $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                            $pay = ($hasil_pokok-$potong);

                        }elseif($request->flags == 11){
                            $flag = 11;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 12){
                            $flag = 12;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 13){
                            $flag = 13;
                            $potong = 0;
                            $pay = 0;
                            $jadwal->check = 3;    
                        }else{
                            $flag = 0;
                            $potong = $jadwal->potongan;
                            $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                            $pay = ($hasil_pokok-$potong);
                        }

                        $jadwal->keterangan = $keterangan;
                        $jadwal->potongan = $potong;
                        $jadwal->pulang_jam = $pulang_jam;
                        $jadwal->flag = $flag;
                        $jadwal->harian = $pay;
                        $jadwal->save();

                        return true;
                    }else{
                        return back()->with('warning', 'Periksa Jam tidak sesuai format');
                    }
                }

            }elseif($filter_emp->shifter->group == 2){
                 // Kalkulasi

                $standar_jam = 8;
                $masuk_jam = Carbon::createFromFormat('d/m/Y H:i', $request->masuk_jam)->format('Y-m-d H:i:s');
                $pulang_jam = Carbon::createFromFormat('d/m/Y H:i', $request->pulang_jam)->format('Y-m-d H:i:s');
                $filter_jadwal =  Carbon::createFromFormat("d/m/Y H:i", $request->masuk_jam)->format('H:i:s');
                $filter_date_start = Carbon::createFromFormat("d/m/Y H:i", $request->masuk_jam)->format('Y-m-d');
                $keterangan = $request->keterangan;

                if($filter_jadwal <= '07:00:00' || $filter_jadwal <= '14:00:00'){
                    $non_shift_jadwal = JadwalShiftEmployee::find(2);
                    $shift = 2;
                    $jadwal_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->start_kerja)->format('H:i:s').'');
                    $jadwal_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->end_kerja)->format('H:i:s').'');
                }else if($filter_jadwal <= '15:00:00' || $filter_jadwal <= '22:00:00'){
                    $non_shift_jadwal = JadwalShiftEmployee::find(3);
                    $shift = 3;
                    $jadwal_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->start_kerja)->format('H:i:s').'');
                    $jadwal_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->end_kerja)->format('H:i:s').'');

                }else if($filter_jadwal <= '23:00:00' || $filter_jadwal <= '07:00:00'){
                    $non_shift_jadwal = JadwalShiftEmployee::find(4);
                    $shift = 4;
                    $jadwal_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->start_kerja)->format('H:i:s').'');
                    $jadwal_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->end_kerja)->format('H:i:s').'')->addDay(1);
                }else{
                    return back()->with('warning', 'Periksa Jam tidak sesuai ');
                }

                $diff = Carbon::createFromFormat('Y-m-d H:i:s', $pulang_jam);
                $telats = $diff->diffInMinutes($jadwal_masuk, true);
                $min_menit = $diff->diffInMinutes($jadwal_masuk, true);
                $min_jam = ($min_menit/60);
                
                $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                $telat = ((strtotime($jadwal_masuk)-strtotime($masuk_jam))/60);
                $lembur = ((strtotime($jadwal_pulang)-strtotime($pulang_jam))/60);

                $jadwal = JadwalShift::where('id', $request->id)->first();
                $jadwal_format = Carbon::parse($jadwal->masuk_jam)->format('Y-m-d H:i:s');
                if($jadwal_format != $masuk_jam){
                    if($telat < 0){
                        // Terlambat
                        $fixed = 0.5;
                        $telats = 0;
                        
                        $telats = abs($telat);
                        if($telats >= 1 && $telats <= 15){
                            var_dump('non potongan');
                            $potongan = 0;
                        }else if($telats > 16 && $telats <= 45){
                            $potongan = (((0.5 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 46 && $telats <= 60){
                            $potongan = (((1 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 61 && $telats <= 90){
                            $potongan = (((1 + $fixed * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 91 && $telats <= 120){
                            $potongan = (((2 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 121 && $telats <= 150){
                            $potongan = (((2 + $fixed * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 151 && $telats <= 180){
                            $potongan = (((3 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 181 && $telats <= 210){
                            $potongan = ((((3 + $fixed) * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 211 && $telats <= 240){
                            $potongan = (((4 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 241 && $telats <= 270){
                            $potongan = ((((4 + $fixed) * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 271 && $telats <= 300){
                            $potongan = (((5 * $ress->gaji_pokok)/30)/7);
                        }else{
                            var_dump('potongan alpha');
                            $potongan = ((1/30) * $ress->gaji_pokok);                       
                        } 
        
                        $hitlembur = $lembur * -1;
                        if($hitlembur >= 60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }
                        
                        $res_awal = substr($non_shift_jadwal->start_kerja, 0, 2);
                        $res_akhir = substr($non_shift_jadwal->end_kerja, 0, 2);
                        
                        if(date('w', strtotime($diff)) == 6) {
                            if($non_shift_jadwal->id == 1){
                                $jadwal_pulang = date_format(date_time_set($diff, $res_akhir-3, 00, 00),'Y-m-d H:i:s');
                                $standar_jam = 5;
                            }
                        }

                        if(isset($ress)){
        
                            $jadwal = JadwalShift::where('id', $request->id)->first();
                            $jadwal->jadwal_masuk = $jadwal_masuk;
                            $jadwal->masuk_jam = $masuk_jam;
                            $jadwal->jadwal_pulang = $jadwal_pulang;
                            $jadwal->pulang_jam = $pulang_jam;
                            $jadwal->standar_jam = $standar_jam;
                            $jadwal->min_menit = $min_menit;
                            $jadwal->min_jam = $min_jam;
                            $jadwal->terlambat = $telat;
                            $jadwal->perbedaan = $hitlembur;
                            $jadwal->potongan = $potongan;
                            $jadwal->flag = 1;
                            $jadwal->shift = $shift;
                            $jadwal->keterangan = $keterangan;
                            $jadwal->save();
            
                            return true;
                        }else{
                            return back()->with('warning', 'Periksa Jam tidak sesuai format');
                        }
                    }else{

                    // Sesuai jadwal tidak telat
                    $hitlembur = $lembur * -1;
                    if($hitlembur>=60){
                        $hitlembur = $hitlembur;
                    }elseif($hitlembur < 0){
                        $hitlembur = $hitlembur;
                    }else{
                        $hitlembur = 0;
                    }

                    $potongan = 0;
                    if($hitlembur < 0){

                        $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                        $fixed = 0.5;
                        $calc = $hitlembur;

                        $telats = 0;
                        $telats = abs($calc);
                        if($telats >= 1 && $telats <= 15){
                            var_dump('non potongan');
                            $potongan = 0;
                        }else if($telats > 16 && $telats <= 45){
                            $potongan = (((0.5 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 46 && $telats <= 60){
                            $potongan = (((1 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 61 && $telats <= 90){
                            $potongan = (((1 + $fixed * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 91 && $telats <= 120){
                            $potongan = (((2 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 121 && $telats <= 150){
                            $potongan = (((2 + $fixed * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 151 && $telats <= 180){
                            $potongan = (((3 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 181 && $telats <= 210){
                            $potongan = ((((3 + $fixed) * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 211 && $telats <= 240){
                            $potongan = (((4 * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 241 && $telats <= 270){
                            $potongan = ((((4 + $fixed) * $ress->gaji_pokok)/30)/7);
                        }else if($telats > 271 && $telats <= 300){
                            $potongan = (((5 * $ress->gaji_pokok)/30)/7);
                        }else{
                            var_dump('potongan alpha');
                            $potongan = ((1/30) * $ress->gaji_pokok);                       
                        }      
                    }
        
                        $jadwal = JadwalShift::where('id', $request->id)->first();
                        if(isset($jadwal)){
                            $jadwal->jadwal_masuk = $jadwal_masuk;
                            $jadwal->masuk_jam = $masuk_jam;
                            $jadwal->jadwal_pulang = $jadwal_pulang;
                            $jadwal->pulang_jam = $pulang_jam;
                            $jadwal->standar_jam = $standar_jam;
                            $jadwal->min_menit = $min_menit;
                            $jadwal->min_jam = $min_jam;
                            $jadwal->terlambat = $telat;
                            $jadwal->perbedaan = $hitlembur;
                            $jadwal->potongan = $potongan;
                            $jadwal->flag = 1;
                            $jadwal->shift = $shift;
                            $jadwal->keterangan = $keterangan;
                            $jadwal->save();
    
                            return true;
                        }else{
                            return back()->with('warning', 'Periksa Jam tidak sesuai format');
                        }
                    }
                }else{
                    
                    $jadwal = JadwalShift::where('id', $request->id)->first();
                    if(isset($jadwal)){

                        if($request->flags == 4){
                            $flag = 4;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 5){
                            $flag = 5;
                            $potong = ((1/30) * $ress->gaji_pokok);
                            $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                            $pay = ($hasil_pokok-$potong);
                        }elseif($request->flags == 6){
                            $flag = 6;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 7){
                            $flag = 7;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 8){
                            $flag = 8;
                            $potong = ((1/30) * $ress->gaji_pokok);
                            $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                            $pay = ($hasil_pokok-$potong);
                        }elseif($request->flags == 9){
                            $flag = 9;
                            $potong = $jadwal->potongan;
                            $pay = 0;
                        }elseif($request->flags == 10){
                            // Non Clocking -> Pulang Cepat
                            $flag = 10;
                            $fixed = 0.5;

                            $diff = Carbon::createFromFormat('Y-m-d H:i:s', $pulang_jam);
                            $min_menit_hitung = $diff->diffInMinutes($jadwal_pulang, true);
                            $min_jam = ($min_menit_hitung/60);

                            $diff2 = Carbon::createFromFormat('Y-m-d H:i:s', $masuk_jam);
                            $min_menit = $diff2->diffInMinutes($diff, true);
                            
                            $telats = abs($min_menit_hitung);


                            if($telats >= 1 && $telats <= 15){
                                $potong = 0;
                            }else if($telats > 16 && $telats <= 45){
                                $potong = (((0.5 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 46 && $telats <= 60){
                                $potong = (((1 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 61 && $telats <= 90){
                                $potong = (((1 + $fixed * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 91 && $telats <= 120){
                                $potong = (((2 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 121 && $telats <= 150){
                                $potong = (((2 + $fixed * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 151 && $telats <= 180){
                                $potong = (((3 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 181 && $telats <= 210){
                                $potong = ((((3 + $fixed) * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 211 && $telats <= 240){
                                $potong = (((4 * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 241 && $telats <= 270){
                                $potong = ((((4 + $fixed) * $ress->gaji_pokok)/30)/7);
                            }else if($telats > 271 && $telats <= 300){
                                $potong = (((5 * $ress->gaji_pokok)/30)/7);
                            }else{
                                $potong = ((1/30) * $ress->gaji_pokok);                       
                            } 
                            
                            $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                            $pay = ($hasil_pokok-$potong);
                            
                            $jadwal->min_menit = $min_menit;
                            $jadwal->min_jam = $min_jam;

                        }elseif($request->flags == 11){
                            $flag = 11;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 12){
                            $flag = 12;
                            $potong = 0;
                            $pay = 0;
                        }elseif($request->flags == 13){
                            $flag = 13;
                            $potong = 0;
                            $pay = 0;
                            $jadwal->check = 3;
                        }else{
                            $flag = 0;
                            $potong = $jadwal->potongan;
                            $hasil_pokok = ((1/30) * $ress->gaji_pokok);                       
                            $pay = ($hasil_pokok-$potong);
                        }
                        // dd($flag);

                        $jadwal->keterangan = $keterangan;
                        $jadwal->potongan = $potong;
                        $jadwal->pulang_jam = $pulang_jam;
                        $jadwal->flag = $flag;
                        $jadwal->harian = $pay;
                        $jadwal->save();


                        return true;
                    }else{
                        return back()->with('warning', 'Periksa Jam tidak sesuai format');
                    }
                }
            }else{
                // Long Shift
                return back()->with('warning', 'Periksa Jadwal Shift apa termasuk Long Shift');
            }
        }catch (Throwable $e) {
            Report($e);
            return back()->with('warning', 'Periksa Jam tidak sesuai '.$e.'.');
        }
    }

    public function fileImportExport()
    {
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $logs = LogAbsensiPegawai::get();

        return view('layouts.backend.pages.hrd.employee.logatt.upload-log')
        ->with('logs', $logs)
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept);
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function fileImport(Request $request)
    {

        $validatedData = $request->validate([

            'file' => 'required',

        ]);

        Excel::import(new LogPegawaiImport, $request->file('file'));


        if($validatedData){
            return back()->with('success', 'The file has been excel/csv imported to log Attandance');
        }else{
            return back()->with('warning', 'The file excel/csv cant be imported to log Attandance');
        }
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function fileExport($slug)
    {
        $date = date("d-m-Y");
        // dd($date);
        return Excel::download(new LogPegawaiExport, 'att-'.$date.'.'.$slug);
    }
}
