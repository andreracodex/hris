<?php

namespace App\Console\Commands;

use App\Models\KalenderKerja;
use Carbon\Carbon;
use DateTime;
use Illuminate\Console\Command;

class WorkingCalender extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'working:workingcalender';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Jadwal Otomatis';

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
        $first_day_this_month = date('Y-01-01'); // hard-coded '01' for first day
        $last_day_this_month  = date('Y-12-t');

        $startDate = new DateTime($first_day_this_month);
        $endDate = new DateTime($last_day_this_month);

        $sundays = array();

        while ($startDate <= $endDate) {
            if ($startDate->format('w') == 0) {
                $sundays[] = $startDate->format('Y-m-d');
            }else{
                $sundays2[] = $startDate->format('Y-m-d');
            }

            $startDate->modify('+1 day');
        }

        foreach ($sundays as $key => $chunk) {
            $check = KalenderKerja::where('kalender_date', '=', $chunk)->first();

            if($check==null){
                KalenderKerja::create([
                    'head' => 'Minggu ' .$key+1,
                    'status' => 0,
                    'kalender_date' => $chunk,
                    'keterangan' => 'Libur minggu ' .$key+1,
                    'all_day' => 1,
                    'finger_id' => 0,
                ]);
                $this->info("Inserted Week Kalender ".$chunk."");
            }else{
                KalenderKerja::where('kalender_date', $chunk)->update([
                    'kalender_date' => $chunk,
                ]);
                $this->warn("Already Inserted week date ".$chunk."");
            }

        }

        foreach ($sundays2 as $key => $chunk2) {
            $check2 = KalenderKerja::where('kalender_date', '=', $chunk2)->first();

            if($check2==null){
                KalenderKerja::create([
                    'head' => 'Hari Kerja ' .$key+1,
                    'status' => 2,
                    'kalender_date' => $chunk2,
                    'keterangan' => 'Hari Kerja ' .$key+1,
                    'all_day' => 1,
                    'finger_id' => 0,
                ]);
                $this->info("Inserted Hari Kerja Kalender ".$chunk2."");
            }else{
                KalenderKerja::where('kalender_date', $chunk2)->update([
                    'kalender_date' => $chunk2,
                ]);
                $this->warn("Already Inserted Hari Kerja Kalender " .$chunk2."");
            }

        }
    }
}
