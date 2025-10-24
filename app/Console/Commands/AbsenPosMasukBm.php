<?php

namespace App\Console\Commands;

use App\Models\LogAbsensiPegawai;
use App\Models\LogActivity;
use Carbon\Carbon;
use FFI\Exception;
use Illuminate\Console\Command;
use Rats\Zkteco\Lib\ZKTeco;

class AbsenPosMasukBm extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'log:posmasuk';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get Attandance Absen POS Security Masuk';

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
        set_time_limit(0);

        $bm1 = 'BM-POS-Masuk';
        $att1 = new ZKTeco('192.168.2.11'); // Masuk
        $result1 = $att1->connect();

        $enableGetDeviceInfo = true;
        $enableGetUsers = true;
        $enableGetData = true;

        // Mesin 1
        if($result1){

            $att1->disableDevice();
            $attendance1 = $att1->getAttendance();

            if (count($attendance1) > 0) {
                $attendance1 = array_reverse($attendance1, true);
                sleep(1);

                try {
                    $users1 = $att1->getUser();
                    sleep(1);
                } catch (Exception $e) {
                    header("HTTP/1.0 404 Not Found");
                    header('HTTP', true, 500); // 500 internal server error
                }

                foreach ($attendance1 as $attItem1) {
                        $Attandance1 = LogAbsensiPegawai::firstOrNew([
                            'fingerprint_id' => $attItem1['id'],
                            'waktu_check_log' => date("Y-m-d H:i:s", strtotime($attItem1['timestamp'])),
                        ],
                        [
                            'uid' => $attItem1['uid'],
                            'fingerprint_id' => $attItem1['id'],
                            'name' => isset($users1[$attItem1['id']]) ? $users1[$attItem1['id']]['name'] : $attItem1['id'],
                            'verify_mode' => $attItem1['state'],
                            'waktu_check_log' => date("Y-m-d H:i:s", strtotime($attItem1['timestamp'])),
                            'status_check_log' =>  1,//$attItem1['type'],
                            'group_check_log' => $bm1,
                        ]);
                        $Attandance1->save();
                }
                    $att1->enableDevice();
                    $att1->disconnect();
                    $this->info("Insert Log $bm1 Today successfully");
            }else{
                $att1->enableDevice();
                $att1->disconnect();
                $this->warn("Attandance Log $bm1 Empty");

                $states1 = 'Attandance Log '.$bm1.' Empty';
                $updated1 = new LogActivity([
                    'log_machine'=> $bm1,
                    'log_time' => Carbon::now()->format('Y-m-d H:i:s'),
                    'log_type' => 0,
                    'status' => $states1,
                ]);
                $updated1->save();
            }

        }else{

            $att1->enableDevice();
            $att1->disconnect();
            $this->warn("Operasi Log $bm1 Gagal");

            $states1 = 'Operasi Log '.$bm1.' Gagal';
            $updated1 = new LogActivity([
                'log_machine'=> $bm1,
                'log_time' => Carbon::now()->format('Y-m-d H:i:s'),
                'log_type' => 1,
                'status' => $states1,
            ]);
            $updated1->save();
        }
    }
}
