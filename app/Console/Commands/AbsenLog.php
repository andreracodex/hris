<?php

namespace App\Console\Commands;

use App\Models\Benefits;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\JadwalShiftEmployee;
use App\Models\KalenderKerja;
use App\Models\LogAbsensiPegawai;
use Carbon\Carbon;
use DateTime;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class AbsenLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'calc:logauto';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate log absen All';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $start = date_create('2023-04-01'); // untuk test
        $end = date_create('2023-04-15'); // untuk test

        // $start = date_create(Carbon::now()->format('Y-m-d')); // origin date
        // $end = date_create(Carbon::now()->addDay()->format('Y-m-d')); // origin date

        $start_dt = date_format(date_time_set($start, 00, 00, 00),'Y-m-d H:i:s');
        $end_dt = date_format(date_time_set($end, 23, 00, 00),'Y-m-d H:i:s');

        $start_date = Carbon::parse($start_dt)->toDateTimeString();
        $end_date = Carbon::parse($end_dt)->toDateTimeString();

        var_dump($start_date, $end_date);

        $employee = Employee::where('is_active', 1)->where('bm_os', '!=', 2)->get();

        $masuk = LogAbsensiPegawai::select('waktu_check_log','fingerprint_id')
                    ->where('status_check_log', 1)
                    //->where('fingerprint_id', 4501) // untuk test
                    ->whereBetween('waktu_check_log', [$start_date, $end_date])
                    ->groupBy('waktu_check_log', 'fingerprint_id')
                    ->orderBy('waktu_check_log', 'ASC')
                    ->orderBy('fingerprint_id', 'ASC')
                    ->get();

        $kalender_group = KalenderKerja::select('kalender_date', 'finger_id')
                    ->whereBetween('kalender_date', [$start_date, $end_date])
                    // ->where('finger_id', 79) // untuk test
                    ->where('all_day', 2)
                    ->orderBy('kalender_date', 'ASC')
                    ->get();
        
        $kalender_ns = KalenderKerja::select('kalender_date', 'finger_id')
                    ->whereBetween('kalender_date', [$start_date, $end_date])
                    // ->where('finger_id', 79) // untuk test
                    ->where('all_day', 1)
                    ->where('status', 0)
                    ->orderBy('kalender_date', 'ASC')
                    ->get();

        // Insert Clocking
        foreach($masuk as $jam_masuk){
            var_dump($jam_masuk->waktu_check_log);
            var_dump($jam_masuk->fingerprint_id);
            $min_menit = null;
            $min_jam = null;
            $jadwal_masuk = null;
            $jadwal_pulang = null;
            $telat = null;
            $filter_jadwal = null;
            $filter_emp = null;

            // filter shift dan non shift
			
            $filter_jadwal =  Carbon::parse($jam_masuk->waktu_check_log)->format('H:i:s');
			$filter_emp = Employee::where('fingerprint_id', $jam_masuk->fingerprint_id)->first();
            
            // Y-m-d For filter
            $filter_date_start = Carbon::parse($jam_masuk->waktu_check_log)->format('Y-m-d');

            if($filter_emp->shifter->group == 1){
                var_dump('NON SHIFT');
                $non_shift_jadwal = JadwalShiftEmployee::find(1);
                $finger = $jam_masuk->fingerprint_id;
                
                
                $jadwal_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->start_kerja)->format('H:i:s').'');
                $jadwal_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $filter_date_start.' '.Carbon::parse($non_shift_jadwal->end_kerja)->format('H:i:s').'');
                // dd($jadwal_masuk, $jadwal_pulang);
                // Check Jadwal
                if($jadwal_masuk==null){
                    $this->warn("Jadwal Masuk Empty");
                }
                if($jadwal_pulang==null){
                    $this->warn("Jadwal Pulang Empty");
                }

                $perkiraan_akhir = Carbon::parse($jam_masuk->waktu_check_log)->addHour(5)->format('Y-m-d H:i:s');
                // dd($perkiraan_akhir);

                try{
                    $find_pulang = LogAbsensiPegawai::select('waktu_check_log')
                    ->where('fingerprint_id', $finger)
                    ->where('status_check_log', 2)
                    ->where('waktu_check_log', '>=', $perkiraan_akhir)
                    ->groupBy('waktu_check_log', 'fingerprint_id')
                    ->orderBy('waktu_check_log', 'ASC')
                    ->firstOrFail();
                }catch(ModelNotFoundException $e){
                    Report($e);
                }
                
                // Jam Masuk Pulang
                $diff = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($find_pulang->waktu_check_log));
                $jam_masuk = $jam_masuk->waktu_check_log;
                $jam_pulang = $find_pulang->waktu_check_log;

                // custom format
                $res_awal = substr($non_shift_jadwal->start_kerja, 0, 2);
                $res_akhir = substr($non_shift_jadwal->end_kerja, 0, 2);

                $telat = ((strtotime($jadwal_masuk)-strtotime($jam_masuk))/60);
                $lembur = ((strtotime($jadwal_pulang)-strtotime($jam_pulang))/60);

                if(date('w', strtotime($diff)) == 6) {
                    $lembur = ((strtotime($jadwal_pulang->subHour(3))-strtotime($jam_pulang))/60);
                }

                $min_menit = $diff->diffInMinutes($jadwal_masuk, true);
                $min_jam = ($min_menit/60);
                $standar_jam = 8;
                $check = 1;

                if(date('w', strtotime($diff)) == 6) {
                    if($non_shift_jadwal->id == 1){
                        $jadwal_pulang = date_format(date_time_set($diff, $res_akhir-3, 00, 00),'Y-m-d H:i:s');
                        $standar_jam = 5;
                    }
                }

                // Telat Absen
                if($telat < 0){

                    $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                    $harian = ((1/30) * $ress->gaji_pokok);
                    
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
                    if($hitlembur>=60){
                        $hitlembur = $hitlembur;
                    }elseif($hitlembur < 0){
                        $hitlembur = $hitlembur;
                    }else{
                        $hitlembur = 0;
                    }
                        $find_jadwal = JadwalShift::where('fk_finger', $finger)
                                            ->whereDate('masuk_jam', $filter_date_start)
                                            ->first();
                                        
                        if($find_jadwal==null){

                            $jadwals = new JadwalShift();
                            $jadwals->fk_finger = $filter_emp->fingerprint_id;
                            $jadwals->user_id = $filter_emp->user_id;
                            $jadwals->jadwal_masuk = $jadwal_masuk;
                            $jadwals->masuk_jam = $jam_masuk;
                            $jadwals->jadwal_pulang = $jadwal_pulang;
                            $jadwals->pulang_jam = $jam_pulang;
                            $jadwals->standar_jam = $standar_jam;
                            $jadwals->min_menit = $min_menit;
                            $jadwals->min_jam = $min_jam;
                            $jadwals->terlambat = $telat;
                            $jadwals->perbedaan = $hitlembur;
                            $jadwals->check = 2;
                            $jadwals->potongan = $potongan;
                            $jadwals->harian = $harian;
                            $jadwals->shift = 1;
                            $jadwals->save();

                            $this->info("NS Terlambat ".$filter_emp->fingerprint_id." to Schedule ".$jam_masuk."");
                        }else{
                            $this->warn("Already Inserted NS ".$jam_masuk."");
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

                        $find_jadwal = JadwalShift::where('fk_finger', $finger)
                                            ->whereDate('masuk_jam', $filter_date_start)
                                            ->first();
                        $check = 1;
                        $potongan = 0;
                        if($hitlembur < 0){

                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $harian = ((1/30) * $ress->gaji_pokok);

                            $check = 2;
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

                        if($find_jadwal==null){
                            
                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $harian = ((1/30) * $ress->gaji_pokok);


                            if($min_jam >= 16){
                                $jadwals = new JadwalShift();
                                $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                $jadwals->user_id = $filter_emp->user_id;
                                $jadwals->jadwal_masuk = $jadwal_masuk;
                                $jadwals->masuk_jam = $jam_masuk;
                                $jadwals->jadwal_pulang = $jadwal_pulang;
                                $jadwals->pulang_jam = $jam_pulang;
                                $jadwals->standar_jam = $standar_jam;
                                $jadwals->min_menit = $min_menit;
                                $jadwals->min_jam = $min_jam;
                                $jadwals->terlambat = 0;
                                $jadwals->perbedaan = $hitlembur;
                                $jadwals->check = 4;
                                $jadwals->potongan = $harian;
                                $jadwals->harian = 0;
                                $jadwals->shift = 1;
                                $jadwals->save();
                                $this->info("NS Tidak Terlambat ".$filter_emp->fingerprint_id." to Schedule ".$jam_masuk."");
                            }else{
                                
                                $jadwals = new JadwalShift();
                                $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                $jadwals->user_id = $filter_emp->user_id;
                                $jadwals->jadwal_masuk = $jadwal_masuk;
                                $jadwals->masuk_jam = $jam_masuk;
                                $jadwals->jadwal_pulang = $jadwal_pulang;
                                $jadwals->pulang_jam = $jam_pulang;
                                $jadwals->standar_jam = $standar_jam;
                                $jadwals->min_menit = $min_menit;
                                $jadwals->min_jam = $min_jam;
                                $jadwals->terlambat = 0;
                                $jadwals->perbedaan = $hitlembur;
                                $jadwals->check = $check;
                                $jadwals->potongan = $potongan;
                                $jadwals->harian = $harian;
                                $jadwals->shift = 1;
                                $jadwals->save();
                                $this->info("NS Tidak Terlambat ".$filter_emp->fingerprint_id." to Schedule ".$jam_masuk."");
                            }
                        
                        }else{
                            $this->warn("Already Inserted NS ".$jam_masuk."");
                        }
                }

            }elseif($filter_emp->shifter->group == 2){
                if($filter_jadwal <= '07:00:00' || $filter_jadwal <= '14:00:00'){

                    var_dump('shift A');
                    $non_shift_jadwal = JadwalShiftEmployee::find(2);
                    $finger_shift = $filter_emp->fingerprint_id;
                    $jadwal_masuk = Carbon::parse($filter_date_start.' '.$non_shift_jadwal->start_kerja.'')->format('Y-m-d H:i:s');
                    $jadwal_pulang = Carbon::parse($filter_date_start.' '.$non_shift_jadwal->end_kerja.'')->format('Y-m-d H:i:s');
                    
                    $perkiraan_akhir = Carbon::parse($jam_masuk->waktu_check_log)->addHour(5)->format('Y-m-d H:i:s');
                
                    try{
                        $find_pulang = LogAbsensiPegawai::select('waktu_check_log')
                        ->where('fingerprint_id', $finger_shift)
                        ->where('status_check_log', 2)
                        ->where('waktu_check_log', '>=', $perkiraan_akhir)
                        ->groupBy('waktu_check_log', 'fingerprint_id')
                        ->orderBy('waktu_check_log', 'ASC')
                        ->firstOrFail();
                    }catch(ModelNotFoundException $e){
                        Report($e);
                    }

                        // Jam Masuk Pulang
                    $diff = Carbon::parse($find_pulang->waktu_check_log);
                    $jam_masuk = $jam_masuk->waktu_check_log;
                    $jam_pulang = $find_pulang->waktu_check_log;

                    // custom format
                    $res_awal = substr($non_shift_jadwal->start_kerja, 0, 2);
                    $res_akhir = substr($non_shift_jadwal->end_kerja, 0, 2);

                    $telat = ((strtotime($jadwal_masuk)-strtotime($jam_masuk))/60);
                    $lembur = ((strtotime($jadwal_pulang)-strtotime($jam_pulang))/60);

                    $min_menit = $diff->diffInMinutes($jadwal_masuk, true);
                    $min_jam = ($min_menit/60);
                    $standar_jam = 8;

                    // Telat Absen
                    if($telat < 0){

                        $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                        $harian = ((1/30) * $ress->gaji_pokok);
                        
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
                        if($hitlembur>=60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }

                        if($hitlembur < 0){
                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $check = 2;
                            $fixed = 0.5;
                            $calc = $hitlembur;

                            $telats = 0;
                            $telats = abs($calc);
                            if($telats >= 1 && $telats <= 15){
                                var_dump('non potongan');
                                var_dump($telats);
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

                        
                            $find_jadwal = JadwalShift::where('fk_finger',  $finger_shift)
                                                ->whereDate('masuk_jam', $filter_date_start)
                                                ->first();

                            if($find_jadwal==null){

                                $jadwals = new JadwalShift();
                                $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                $jadwals->user_id = $filter_emp->user_id;
                                $jadwals->jadwal_masuk = $jadwal_masuk;
                                $jadwals->masuk_jam = $jam_masuk;
                                $jadwals->jadwal_pulang = $jadwal_pulang;
                                $jadwals->pulang_jam = $jam_pulang;
                                $jadwals->standar_jam = $standar_jam;
                                $jadwals->min_menit = $min_menit;
                                $jadwals->min_jam = $min_jam;
                                $jadwals->terlambat = $telat;
                                $jadwals->perbedaan = $hitlembur;
                                $jadwals->check = 2;
                                $jadwals->potongan = $potongan;
                                $jadwals->harian = $harian;
                                $jadwals->shift = 2;
                                $jadwals->save();

                                $this->info("Shift A Telat".$filter_emp->fingerprint_id." to Schedule");
                            }else{
                                $this->warn('Already Inserted Shift A');
                            }
                    }else{

                        // dd('tidak telat');
                        // Sesuai jadwal

                        $hitlembur = $lembur * -1;
                        if($hitlembur>=60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }
                            $find_jadwal = JadwalShift::where('fk_finger',  $finger_shift)
                                                ->whereDate('masuk_jam', $filter_date_start)
                                                ->first();
                            $check = 1;
                            $potongan = 0;
                            if($hitlembur < 0){
                                $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                                $harian = ((1/30) * $ress->gaji_pokok);
                                
                                $check = 2;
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

                            if($find_jadwal==null){
                                $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                                $harian = ((1/30) * $ress->gaji_pokok);

                                if($min_jam >= 16){
                                    $jadwals = new JadwalShift();
                                    $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                    $jadwals->user_id = $filter_emp->user_id;
                                    $jadwals->jadwal_masuk = $jadwal_masuk;
                                    $jadwals->masuk_jam = $jam_masuk;
                                    $jadwals->jadwal_pulang = $jadwal_pulang;
                                    $jadwals->pulang_jam = $jam_pulang;
                                    $jadwals->standar_jam = $standar_jam;
                                    $jadwals->min_menit = $min_menit;
                                    $jadwals->min_jam = $min_jam;
                                    $jadwals->terlambat = 0;
                                    $jadwals->perbedaan = $hitlembur;
                                    $jadwals->check = 4;
                                    $jadwals->potongan = $harian;
                                    $jadwals->harian = 0;
                                    $jadwals->shift = 2;
                                    $jadwals->save();

                                    $this->warn("Shift A Finger NCK ".$filter_emp->fingerprint_id." to Schedule");
                                }else{

                                    $jadwals = new JadwalShift();
                                    $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                    $jadwals->user_id = $filter_emp->user_id;
                                    $jadwals->jadwal_masuk = $jadwal_masuk;
                                    $jadwals->masuk_jam = $jam_masuk;
                                    $jadwals->jadwal_pulang = $jadwal_pulang;
                                    $jadwals->pulang_jam = $jam_pulang;
                                    $jadwals->standar_jam = $standar_jam;
                                    $jadwals->min_menit = $min_menit;
                                    $jadwals->min_jam = $min_jam;
                                    $jadwals->terlambat = 0;
                                    $jadwals->perbedaan = $hitlembur;
                                    $jadwals->check = $check;
                                    $jadwals->potongan = $potongan;
                                    $jadwals->harian = $harian;
                                    $jadwals->shift = 2;
                                    $jadwals->save();

                                    $this->info("Shift A Finger ".$filter_emp->fingerprint_id." to Schedule");
                                }
                            }else{
                                $this->warn('Already Inserted Shift A');
                            }
                    }
                }else if($filter_jadwal <= '15:00:00' || $filter_jadwal <= '22:00:00'){
                    var_dump('shift B');
                    $non_shift_jadwal = JadwalShiftEmployee::find(3);
                    $finger_shift = $filter_emp->fingerprint_id;
                    
                    $jadwal_masuk = Carbon::parse($filter_date_start.' '.$non_shift_jadwal->start_kerja.'')->format('Y-m-d H:i:s');
                    $jadwal_pulang = Carbon::parse($filter_date_start.' '.$non_shift_jadwal->end_kerja.'')->format('Y-m-d H:i:s');
                    
                    $perkiraan_akhir = Carbon::parse($jam_masuk->waktu_check_log)->addHour(5)->format('Y-m-d H:i:s');
                    
                    try{
                        $find_pulang = LogAbsensiPegawai::select('waktu_check_log')
                        ->where('fingerprint_id', $finger_shift)
                        ->where('status_check_log', 2)
                        ->where('waktu_check_log', '>=', $perkiraan_akhir)
                        ->groupBy('waktu_check_log', 'fingerprint_id')
                        ->orderBy('waktu_check_log', 'ASC')
                        ->firstOrFail();
                    }catch(ModelNotFoundException $e){
                        Report($e);
                    }
                        // Jam Masuk Pulang
                    $diff = Carbon::parse($find_pulang->waktu_check_log);
                    $jam_masuk = $jam_masuk->waktu_check_log;
                    $jam_pulang = $find_pulang->waktu_check_log;

                    // custom format
                    $res_awal = substr($non_shift_jadwal->start_kerja, 0, 2);
                    $res_akhir = substr($non_shift_jadwal->end_kerja, 0, 2);

                    $telat = ((strtotime($jadwal_masuk)-strtotime($jam_masuk))/60);
                    $lembur = ((strtotime($jadwal_pulang)-strtotime($jam_pulang))/60);

                    $min_menit = $diff->diffInMinutes($jadwal_masuk, true);
                    $min_jam = ($min_menit/60);
                    $standar_jam = 8;

                        // Telat Absen
                    if($telat < 0){

                        $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                        $harian = ((1/30) * $ress->gaji_pokok);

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
                        if($hitlembur>=60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }

                        if($hitlembur < 0){
                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $check = 2;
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

                        
                            $find_jadwal = JadwalShift::where('fk_finger',  $finger_shift)
                                                ->whereDate('masuk_jam', $filter_date_start)
                                                ->first();

                            if($find_jadwal==null){

                                $jadwals = new JadwalShift();
                                $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                $jadwals->user_id = $filter_emp->user_id;
                                $jadwals->jadwal_masuk = $jadwal_masuk;
                                $jadwals->masuk_jam = $jam_masuk;
                                $jadwals->jadwal_pulang = $jadwal_pulang;
                                $jadwals->pulang_jam = $jam_pulang;
                                $jadwals->standar_jam = $standar_jam;
                                $jadwals->min_menit = $min_menit;
                                $jadwals->min_jam = $min_jam;
                                $jadwals->terlambat = $telat;
                                $jadwals->perbedaan = $hitlembur;
                                $jadwals->check = 2;
                                $jadwals->potongan = $potongan;
                                $jadwals->harian = $harian;
                                $jadwals->shift = 3;
                                $jadwals->save();

                                $this->info("Shift B Telat ".$filter_emp->fingerprint_id." to Schedule");
                            }else{
                                $this->warn('Already Inserted Shift B');
                            }
                    }else{

                        // dd('tidak telat');
                        // Sesuai jadwal

                        $hitlembur = $lembur * -1;
                        if($hitlembur>=60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }

                        $check = 1;
                        $potongan = 0;
                        if($hitlembur < 0){
                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $harian = ((1/30) * $ress->gaji_pokok);

                            $check = 2;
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


                            $find_jadwal = JadwalShift::where('fk_finger',  $finger_shift)
                                                ->whereDate('masuk_jam', $filter_date_start)
                                                ->first();

                            if($find_jadwal==null){
                                $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                                $harian = ((1/30) * $ress->gaji_pokok);

                                if($min_jam >= 16){
                                    $jadwals = new JadwalShift();
                                    $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                    $jadwals->user_id = $filter_emp->user_id;
                                    $jadwals->jadwal_masuk = $jadwal_masuk;
                                    $jadwals->masuk_jam = $jam_masuk;
                                    $jadwals->jadwal_pulang = $jadwal_pulang;
                                    $jadwals->pulang_jam = $jam_pulang;
                                    $jadwals->standar_jam = $standar_jam;
                                    $jadwals->min_menit = $min_menit;
                                    $jadwals->min_jam = $min_jam;
                                    $jadwals->terlambat = 0;
                                    $jadwals->perbedaan = $hitlembur;
                                    $jadwals->check = 4;
                                    $jadwals->potongan = $harian;
                                    $jadwals->harian = 0;
                                    $jadwals->shift = 3;
                                    $jadwals->save();

                                    $this->warn("Shift B Finger NCK ".$filter_emp->fingerprint_id." to Schedule");
                                }else{
                                    $jadwals = new JadwalShift();
                                    $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                    $jadwals->user_id = $filter_emp->user_id;
                                    $jadwals->jadwal_masuk = $jadwal_masuk;
                                    $jadwals->masuk_jam = $jam_masuk;
                                    $jadwals->jadwal_pulang = $jadwal_pulang;
                                    $jadwals->pulang_jam = $jam_pulang;
                                    $jadwals->standar_jam = $standar_jam;
                                    $jadwals->min_menit = $min_menit;
                                    $jadwals->min_jam = $min_jam;
                                    $jadwals->terlambat = 0;
                                    $jadwals->perbedaan = $hitlembur;
                                    $jadwals->check = $check;
                                    $jadwals->potongan = $potongan;
                                    $jadwals->harian = $harian;
                                    $jadwals->shift = 3;
                                    $jadwals->save();

                                    $this->info("Shift B Finger ".$filter_emp->fingerprint_id." to Schedule");
                                }
                            }else{
                                $this->warn('Already Inserted Shift B');
                            }
                    }
                }else if($filter_jadwal <= '23:00:00' || $filter_jadwal <= '07:00:00'){
                    var_dump('shift C');
                    $non_shift_jadwal = JadwalShiftEmployee::find(4);
                    $finger_shift = $filter_emp->fingerprint_id;
                    $jadwal_masuk = Carbon::parse($filter_date_start.' '.$non_shift_jadwal->start_kerja.'')->format('Y-m-d H:i:s');
                    $jadwal_pulang = Carbon::parse($filter_date_start.' '.$non_shift_jadwal->end_kerja.'')->addDay(1)->format('Y-m-d H:i:s');
                    $perkiraan_akhir = Carbon::parse($jam_masuk->waktu_check_log)->addHour(5)->format('Y-m-d H:i:s');
       
                    try{
                        $find_pulang = LogAbsensiPegawai::select('waktu_check_log')
                        ->where('fingerprint_id', $finger_shift)
                        ->where('status_check_log', 2)
                        ->where('waktu_check_log', '>=', $perkiraan_akhir)
                        ->groupBy('waktu_check_log', 'fingerprint_id')
                        ->orderBy('waktu_check_log', 'ASC')
                        ->firstOrFail();
                    }catch(ModelNotFoundException $e){
                        Report($e);
                    }

                        // Jam Masuk Pulang
                    $diff = Carbon::parse($find_pulang->waktu_check_log);
					
                    $jam_masuk = $jam_masuk->waktu_check_log;
                    $jam_pulang = $find_pulang->waktu_check_log;

                    // custom format
                    $res_awal = substr($non_shift_jadwal->start_kerja, 0, 2);
                    $res_akhir = substr($non_shift_jadwal->end_kerja, 0, 2);

                    $telat = ((strtotime($jadwal_masuk)-strtotime($jam_masuk))/60);
                    $lembur = ((strtotime($jadwal_pulang)-strtotime($jam_pulang))/60);

                    $min_menit = $diff->diffInMinutes($jadwal_masuk, true);
				
                    $min_jam = ($min_menit/60);
                    $standar_jam = 8;

                        // Telat Absen
                    if($telat < 0){

                        $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                        $harian = ((1/30) * $ress->gaji_pokok);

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
                        if($hitlembur>=60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }

                        if($hitlembur < 0){
                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $check = 2;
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

                        
                            $find_jadwal = JadwalShift::where('fk_finger',  $finger_shift)
                                                ->whereDate('masuk_jam', $filter_date_start)
                                                ->first();

                            if($find_jadwal==null){
                                
                                $jadwals = new JadwalShift();
                                $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                $jadwals->user_id = $filter_emp->user_id;
                                $jadwals->jadwal_masuk = $jadwal_masuk;
                                $jadwals->masuk_jam = $jam_masuk;
                                $jadwals->jadwal_pulang = $jadwal_pulang;
                                $jadwals->pulang_jam = $jam_pulang;
                                $jadwals->standar_jam = $standar_jam;
                                $jadwals->min_menit = $min_menit;
                                $jadwals->min_jam = $min_jam;
                                $jadwals->terlambat = $telat;
                                $jadwals->perbedaan = $hitlembur;
                                $jadwals->check = 2;
                                $jadwals->potongan = $potongan;
                                $jadwals->harian = $harian;
                                $jadwals->shift = 4;
                                $jadwals->save();

                                $this->info("Shift C Telat".$filter_emp->fingerprint_id." to Schedule");
                            }else{
                                $this->warn('Already Inserted Shift C');
                            }
                    }else{

                        // dd('tidak telat');
                        // Sesuai jadwal

                        $hitlembur = $lembur * -1;
                        if($hitlembur>=60){
                            $hitlembur = $hitlembur;
                        }elseif($hitlembur < 0){
                            $hitlembur = $hitlembur;
                        }else{
                            $hitlembur = 0;
                        }

                        $check = 1;
                        $potongan = 0;
                        if($hitlembur < 0){
                            $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                            $harian = ((1/30) * $ress->gaji_pokok);

                            $check = 2;
                            $fixed = 0.5;
                            $calc = $hitlembur;

                            $telats = 0;
                            $telats = abs($calc);
                            if($telats >= 1 && $telats <= 15){
                                var_dump('non potongan');
                                var_dump($telats);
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

                            $find_jadwal = JadwalShift::where('fk_finger',  $finger_shift)
                                                ->whereDate('masuk_jam', $filter_date_start)
                                                ->first();
                            // dd($jadwal_masuk);
                            $check = 1;
                            $potongan = 0;

                            if($find_jadwal==null){
                                $ress = Benefits::where('fk_pegawai', $filter_emp->user_id)->first();
                                $harian = ((1/30) * $ress->gaji_pokok);

                                if($min_jam >= 16){
                                    $jadwals = new JadwalShift();
                                    $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                    $jadwals->user_id = $filter_emp->user_id;
                                    $jadwals->jadwal_masuk = $jadwal_masuk;
                                    $jadwals->masuk_jam = $jam_masuk;
                                    $jadwals->jadwal_pulang = $jadwal_pulang;
                                    $jadwals->pulang_jam = $jam_pulang;
                                    $jadwals->standar_jam = $standar_jam;
                                    $jadwals->min_menit = $min_menit;
                                    $jadwals->min_jam = $min_jam;
                                    $jadwals->terlambat = 0;
                                    $jadwals->perbedaan = $hitlembur;
                                    $jadwals->check = 4;
                                    $jadwals->potongan = $harian;
                                    $jadwals->harian = 0;
                                    $jadwals->shift = 4;
                                    $jadwals->save();

                                    $this->warn("Shift C Finger NCK ".$filter_emp->fingerprint_id." to Schedule");
                                }else{
                                    $jadwals = new JadwalShift();
                                    $jadwals->fk_finger = $filter_emp->fingerprint_id;
                                    $jadwals->user_id = $filter_emp->user_id;
                                    $jadwals->jadwal_masuk = $jadwal_masuk;
                                    $jadwals->masuk_jam = $jam_masuk;
                                    $jadwals->jadwal_pulang = $jadwal_pulang;
                                    $jadwals->pulang_jam = $jam_pulang;
                                    $jadwals->standar_jam = $standar_jam;
                                    $jadwals->min_menit = $min_menit;
                                    $jadwals->min_jam = $min_jam;
                                    $jadwals->terlambat = 0;
                                    $jadwals->perbedaan = $hitlembur;
                                    $jadwals->check = $check;
                                    $jadwals->potongan = $potongan;
                                    $jadwals->harian = $harian;
                                    $jadwals->shift = 4;
                                    $jadwals->save();

                                    $this->info("Shift C Finger ".$filter_emp->fingerprint_id." to Schedule");
                                }
                            }else{
                                $this->warn('Already Inserted Shift C');
                            }
                    }
                }else{
                    $this->warn('Shift Not Found');
                }
            }else{
                $this->warn('Long Shift');
            }

        }

        // Libur Shift Input
        foreach($kalender_group as $key => $value){
            $finger = $value->finger_id;
            if($finger==null){
                $this->info("Log Schedule Not Found or Empty");
            }

            var_dump($finger);
            $filter_emp = Employee::where('fingerprint_id', $finger)->first();
            
            try{
                $minggu = KalenderKerja::where('kalender_date', $value->kalender_date)
                ->where('finger_id', $finger)
                ->where('status', 0)
                ->where('all_day', 2)
                ->firstOrFail();
            }catch(ModelNotFoundException $e){
                Report($e);
            }
            
            if($filter_emp->shifter->group == 2){
                
                if($minggu!=null){
                    $check = 3;

                    $conversion = Carbon::parse($value->kalender_date)->format('Y-m-d H:i:s');

                    $jadwal_kerja  = JadwalShift::where('jadwal_masuk', $conversion)
                                                ->where('fk_finger', $filter_emp->fingerprint_id)                            
                                                ->first();

                    if($jadwal_kerja == null){

                        $jadwals_grp = new JadwalShift();
                        $jadwals_grp->fk_finger = $filter_emp->fingerprint_id;
                        $jadwals_grp->user_id = $filter_emp->user_id;
                        $jadwals_grp->jadwal_masuk = $value->kalender_date;
                        $jadwals_grp->masuk_jam = $value->kalender_date;
                        $jadwals_grp->jadwal_pulang = $value->kalender_date;
                        $jadwals_grp->pulang_jam = $value->kalender_date;
                        $jadwals_grp->standar_jam = 0;
                        $jadwals_grp->min_menit = 0;
                        $jadwals_grp->min_jam = 0;
                        $jadwals_grp->terlambat = 0;
                        $jadwals_grp->perbedaan = 0;
                        $jadwals_grp->potongan = 0;
                        $jadwals_grp->shift = 0;
                        $jadwals_grp->check = $check;
                        $jadwals_grp->save();
    
                        $this->info("Insert Log Att Shift Finger ".$filter_emp->fingerprint_id." to Schedule Today successfully");
                    }else{
                        $this->warn("Already Inserted Libur Schedule ");
                    }
                    
                }else{
                    $this->info("Log Schedule Not Found or Empty");
                }
            }
        }

        // Alfa
        foreach($employee as $full){
            // select kalender_date 
            // from kalender_kerja where all_day = 1 
            // AND kalender_date BETWEEN "'.$start_date.'" and "'.$end_date.'"
            // and kalender_date NOT IN (
            //     select CONVERT(VARCHAR, waktu_check_log, 20) as kalender_date 
            //     from log_absensi_pegawai 
            //     where status_check_log = 1 and 
            //     waktu_check_log BETWEEN "'.$start_date.'" and "'.$end_date.'" and 
            //     fingerprint_id = '.$full->fingerprint_id.'
            // )
            // ORDER BY kalender_date ASC
            // dd($start_date, $end_date, $full->fingerprint_id);
            $kalen = DB::select("select kalender_date
            from kalender_kerja as kal 
						where kal.all_day = 1
            AND kal.kalender_date BETWEEN '".$start_date."' and '".$end_date."'
            AND kal.kalender_date NOT IN (
                    select CONVERT(VARCHAR, logs.waktu_check_log, 20)  as kalender_date
                    from log_absensi_pegawai as logs
                    where logs.status_check_log = 1 and
                    logs.waktu_check_log BETWEEN '".$start_date."' and '".$end_date."' and
                    logs.fingerprint_id = ".$full->fingerprint_id.")
            ORDER BY kalender_date ASC");
            // dd($kalen);
            if($kalen != null){
                $filter_emp = Employee::where('fingerprint_id', $full->fingerprint_id)->first();
                if($filter_emp->shifter->group == 1){
                    foreach($kalen as $kalender){
                        var_dump('Alfa NS');
                        $jadwal_alfa = JadwalShift::where('jadwal_masuk', $kalender->kalender_date)
                                                ->where('fk_finger', $filter_emp->fingerprint_id)
                                                ->first();

                        $ress = Benefits::where('fk_pegawai', $full->user_id)->first();
                        $potongan = ((1/30) * $ress->gaji_pokok);

                        if($jadwal_alfa == null ){
                            $jadwals_alfa = new JadwalShift();
                            $jadwals_alfa->fk_finger = $full->fingerprint_id;
                            $jadwals_alfa->user_id = $full->user_id;
                            $jadwals_alfa->jadwal_masuk = $kalender->kalender_date;
                            $jadwals_alfa->masuk_jam = $kalender->kalender_date;
                            $jadwals_alfa->jadwal_pulang = $kalender->kalender_date;
                            $jadwals_alfa->pulang_jam = $kalender->kalender_date;
                            $jadwals_alfa->standar_jam = 0;
                            $jadwals_alfa->min_menit = 0;
                            $jadwals_alfa->min_jam = 0;
                            $jadwals_alfa->terlambat = 0;
                            $jadwals_alfa->perbedaan = 0;
                            $jadwals_alfa->check = 0;
                            $jadwals_alfa->shift = 0;
                            $jadwals_alfa->potongan = $potongan;
                            $jadwals_alfa->harian = 0;
                            $jadwals_alfa->save();
            
                            $this->info("Alfa Inserted ".$full->fingerprint_id." to Schedule");
                        }else{
                            $this->warn("Already Inserted Alfa");
                        }
                    }
                }else if($filter_emp->shifter->group == 2){
                    foreach($kalen as $kalender){
                        var_dump('Alfa Shift');
                        $jadwal_alfa = JadwalShift::where('jadwal_masuk', $kalender->kalender_date)
                                                ->where('fk_finger', $full->fingerprint_id)
                                                ->first();

                        $ress = Benefits::where('fk_pegawai', $full->user_id)->first();
                        $potongan = ((1/30) * $ress->gaji_pokok);

                        if($jadwal_alfa == null ){
                            $jadwals_alfa = new JadwalShift();
                            $jadwals_alfa->fk_finger = $full->fingerprint_id;
                            $jadwals_alfa->user_id = $full->user_id;
                            $jadwals_alfa->jadwal_masuk = $kalender->kalender_date;
                            $jadwals_alfa->masuk_jam = $kalender->kalender_date;
                            $jadwals_alfa->jadwal_pulang = $kalender->kalender_date;
                            $jadwals_alfa->pulang_jam = $kalender->kalender_date;
                            $jadwals_alfa->standar_jam = 0;
                            $jadwals_alfa->min_menit = 0;
                            $jadwals_alfa->min_jam = 0;
                            $jadwals_alfa->terlambat = 0;
                            $jadwals_alfa->perbedaan = 0;
                            $jadwals_alfa->check = 0;
                            $jadwals_alfa->shift = 0;
                            $jadwals_alfa->potongan = $potongan;
                            $jadwals_alfa->harian = 0;
                            $jadwals_alfa->save();
            
                            $this->info("Alfa Inserted ".$full->fingerprint_id." to Schedule");
                        }else{
                            $this->warn("Already Inserted Alfa");
                        }
                    }
                }else{
                    // foreach($kalen as $kalender){
                        var_dump('Long Shift');
                    //     // $jadwal_alfa = JadwalShift::where('jadwal_masuk', $kalender->kalender_date)
                    //     //                         ->where('fk_finger', $full->fingerprint_id)
                    //     //                         ->first();

                    //     // $ress = Benefits::where('fk_pegawai', $full->user_id)->first();
                    //     // $potongan = ((1/30) * $ress->gaji_pokok);

                    //     // if($jadwal_alfa == null ){
                    //     //     $jadwals_alfa = new JadwalShift();
                    //     //     $jadwals_alfa->fk_finger = $full->fingerprint_id;
                    //     //     $jadwals_alfa->user_id = $full->user_id;
                    //     //     $jadwals_alfa->jadwal_masuk = $kalender->kalender_date;
                    //     //     $jadwals_alfa->masuk_jam = $kalender->kalender_date;
                    //     //     $jadwals_alfa->jadwal_pulang = $kalender->kalender_date;
                    //     //     $jadwals_alfa->pulang_jam = $kalender->kalender_date;
                    //     //     $jadwals_alfa->standar_jam = 0;
                    //     //     $jadwals_alfa->min_menit = 0;
                    //     //     $jadwals_alfa->min_jam = 0;
                    //     //     $jadwals_alfa->terlambat = 0;
                    //     //     $jadwals_alfa->perbedaan = 0;
                    //     //     $jadwals_alfa->check = 0;
                    //     //     $jadwals_alfa->shift = 0;
                    //     //     $jadwals_alfa->potongan = $potongan;
                    //     //     $jadwals_alfa->save();
            
                    //     //     $this->info("Alfa Inserted ".$full->fingerprint_id." to Schedule");
                    //     // }else{
                    //     //     $this->warn("Already Inserted Alfa");
                    //     // }
                    // }
                }
            }
        }

          // Libur Non Shift
        foreach($employee as $key => $value){
            $filter_emp = Employee::where('fingerprint_id', $value->fingerprint_id)->first();
            if($filter_emp->shifter->group == 1){
                foreach($kalender_ns as $nonshift){
                    
                    $find_jadwal = JadwalShift::where('fk_finger', $filter_emp->fingerprint_id)
                                            ->where('jadwal_masuk', $nonshift->kalender_date)
                                            ->first();
                    $find =  Employee::where('fingerprint_id', $filter_emp->fingerprint_id)->first();
                    $ress = Benefits::where('fk_pegawai', $find->user_id)->first();
                    $harian = ((1/30) * $ress->gaji_pokok);
                                                
                    if($find_jadwal != null ){
                        $find_jadwal->check = 3;
                        $find_jadwal->potongan = 0;
                        $find_jadwal->harian = $harian;
                        $find_jadwal->save();
        
                        $this->info("Libur Updated ");
                    }else{
                        $this->warn("Already Inserted Libur");
                    }
                }
            }else{
                $this->warn("Shift Detected");
            }
        }
    }
}
