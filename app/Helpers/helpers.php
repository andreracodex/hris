<?php

use App\Models\Benefits;
use App\Models\Contract;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\JadwalShiftEmployee;
use App\Models\Pajak;
use App\Models\Pinjaman;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Stevebauman\Location\Facades\Location;

    function location($ip){
        // Dynamic IP address
        $location = Location::get($ip);

        return $location;
    }

    function user_setting(){
        $user = Auth()->user();
        $profile = UserSetting::where('user_id', $user->id)->get();

        return $profile;
    }

    function setting_web(){
        $data = Setting::all();
        return $data;
    }

    function pegawai_detail(){
        $user = Auth()->user();
        $pegawai = Employee::join('departments', 'departments.id', '=', 'employees.fk_department_id')
                            ->leftJoin('divisions', 'divisions.department_id', '=', 'departments.id' )
                            ->where('employees.user_id', $user->id)->first();

        return $pegawai;
    }

    function pegawai_detail_slip($id){
        $pegawai = Employee::join('departments', 'departments.id', '=', 'employees.fk_department_id')
                            ->leftJoin('divisions', 'divisions.department_id', '=', 'departments.id' )
                            ->where('employees.user_id', $id)->first();

        return $pegawai;
    }

    function deduction($koperasi, $perushaan, $denda){
         // Loan
        $loan_koperasi = Pinjaman::where('employee_id', $koperasi)
                ->where('jenis_pinjaman', 1)
                ->where('status', 0)
                ->first();

        $loan_perusahaan = Pinjaman::where('employee_id', $perushaan)
                ->where('jenis_pinjaman', 2)
                ->where('status', 0)
                ->first();

        $loan_denda = Pinjaman::where('employee_id', $denda)
                ->where('jenis_pinjaman', 3)
                ->where('status', 0)
                ->first();

        return [$loan_koperasi, $loan_perusahaan, $loan_denda];
    }

    function contract(){
        $user = Auth()->user();
        $startDate = Carbon::now()->format('Y-m-d');
        $endDate = Carbon::now()->addDays(60)->format('Y-m-d');

        $contract_end = Contract::join('users', 'users.id', '=', 'contracts.employee_id')
                                ->join('employees', 'employees.user_id', '=', 'contracts.employee_id')
                                ->join('departments', 'departments.id', '=', 'employees.fk_department_id')
                                ->where('status_kontrak', 1)
                                ->where('end_contract','>=', $startDate)
                                ->where('end_contract','<=',$endDate)
                                ->where('employees.user_id', $user->id)
                                ->get();

        return $contract_end;
    }

    function counts_contract(){
        $user = Auth()->user();
        $startDate = Carbon::now()->format('Y-m-d');
        $endDate = Carbon::now()->addDays(60)->format('Y-m-d');

        $contract_end = Contract::join('users', 'users.id', '=', 'contracts.employee_id')
                                ->join('employees', 'employees.user_id', '=', 'contracts.employee_id')
                                ->join('departments', 'departments.id', '=', 'employees.fk_department_id')
                                ->where('status_kontrak', 1)
                                ->where('end_contract','>=', $startDate)
                                ->where('end_contract','<=',$endDate)
                                ->where('employees.user_id', $user->employee_id)
                                ->first();

        return $contract_end;
    }

    function rupiah_angka($angka){

        $hasil_rupiah = "" . number_format($angka,2,',','.');
        return $hasil_rupiah;
    }

    function rupiah($angka){

        $set = Setting::find(6);

        $hasil_rupiah = "$set->value " . number_format($angka,2,',','.');
        return $hasil_rupiah;
    }

    function menit_jam($time, $format = '%02d jam %02d menit') {
        if ($time < 1) {
            return;
        }
        $hours = floor($time / 60);
        $minutes = ($time % 60);

        return sprintf($format, $hours, $minutes);
    }

    function jadwals($jadwal_id){
        $jadwal = JadwalShiftEmployee::select('start_kerja','end_kerja','jam_kerja')
                                        ->where('id', $jadwal_id)
                                        ->first();

        return $jadwal;
    }

    function pph($salary, $employee_id, $jpk){

        $umr = Setting::find(47);
        $bea_jabatan = Setting::find(48);
        $gaji_umr = (float)$umr->value;
        $JKK = (0.003 * $gaji_umr);
        $JKM = (0.0089 * $gaji_umr);
        $JHT = ((0.04 * $gaji_umr) * 12);
        $JPK = $jpk;


        // Bruto  (gaji + lembur + tunjangan - absen);
        // Bruto 2 ((bruto 1) + (JKK + JKM + JPK));
        $total_pendapatan = (($salary + $JKM + $JKK + $JPK) * 12);
        $benefits = Benefits::where('fk_pegawai', $employee_id)->first();
        $jk = User::where('id', $benefits->fk_pegawai)->first();
        $tanggungan = $benefits->jumlah_anak;
        $pajak = Pajak::get();
        
        if ($benefits->status_pernikahan == 0) {
            // Belum kawin 0 tangungan - PTKP TK/0      
            $ptkp = $pajak[0]->value; 
        }elseif($benefits->status_pernikahan == 1 && $jk->jenis_kelamin_ktp == 1 ){ 
            if($tanggungan >= 3) {
                $ptkp = $pajak[7]->value;
            } elseif ($tanggungan === 2) {
                $ptkp = $pajak[6]->value;
            } elseif ($tanggungan === 1) {
                $ptkp = $pajak[5]->value;
            } else {
                $ptkp = $pajak[4]->value;
            }
        }elseif($benefits->status_pernikahan == 1 && $jk->jenis_kelamin_ktp == 2 ){
            // Perempuan Ikut Suami
            $ptkp = $pajak[0]->value; 
        }else{
            // Janda Duda
            if($tanggungan >= 3) {
                $ptkp = $pajak[3]->value;
            } elseif ($tanggungan === 2) {
                $ptkp = $pajak[2]->value;
            } elseif ($tanggungan === 1) {
                $ptkp = $pajak[1]->value;
            } else {
                $ptkp = $pajak[0]->value;
            }
        }

        $jabatan = (0.05 * $total_pendapatan);
        if($jabatan >= (float)$bea_jabatan->value){
            $jabatan = (float)$bea_jabatan->value;
        }

        $neto_setahun = ($total_pendapatan - $jabatan - $JHT);
        $pkp = ($neto_setahun - $ptkp);
        
        $pph21 = new PPH21Calculator();
        $potongan = $pph21->calculate($pkp);

        if($benefits->nomor_npwp == null && $benefits->npwp_status == 0){
            $hasil = ($potongan/12);
            $hasil_akhir = $hasil + (0.2 * $hasil);
        }else{
            $hasil_akhir = ($potongan/12);
        }

        return $hasil_akhir;
    }

    class PPH21Calculator
    {
        private function firstRule(float $pkp_hit): float
        {
            if (0 < $pkp_hit && 60000000 >= $pkp_hit) {//0 - 60jt
                return $pkp_hit * 0.05;
            }
            return 0;
        }

        private function secondRule(float $pkp_hit): float
        {
            if (60000000 < $pkp_hit && 250000000 >= $pkp_hit) {//60jt - 250jt
                $pkp_hit -= 60000000;
                $prev = $this->firstRule(60000000);
                return ($pkp_hit * 0.15) + $prev;
            }
            return 0;
        }

        private function thirdRule(float $pkp_hit): float
        {
            if (250000000 < $pkp_hit && 500000000 >= $pkp_hit) {//250jt - 500jt
                $pkp_hit -= 250000000;
                $prev = $this->secondRule(250000000);
                return ($pkp_hit * 0.25) + $prev;
            }
            return 0;
        }

        private function fourthRule(float $pkp_hit): float
        {
            if (500000000 < $pkp_hit && 5000000000 >= $pkp_hit) {//> 500jt - 5M 
                $pkp_hit -= 500000000;
                $prev = $this->thirdRule(500000000);
                return ($pkp_hit * 0.3) + $prev;
            }
            return 0;
        }

        private function fiveRule(float $pkp_hit): float
        {
            if (5000000000 < $pkp_hit && 100000000000000 >= $pkp_hit) {//> 5M - 100M
                $pkp_hit -= 5000000000;
                $prev = $this->thirdRule(5000000000);
                return ($pkp_hit * 0.35) + $prev;
            }
            return 0;
        }

        public function calculate(float $pkp_hit): float
        {
            return $this->firstRule($pkp_hit) ?: $this->secondRule($pkp_hit) ?: $this->thirdRule($pkp_hit) ?: $this->fourthRule($pkp_hit) ?: $this->fiveRule($pkp_hit);
        }
    }

    function jadwal_cari($id, $start, $end){

        $jadwal = DB::select(DB::raw('select * from 
                            (select * from jadwal_shift where jadwal_masuk BETWEEN "'.$start.'" AND "'.$end.'" AND user_id = '.$id.') as A 
                        LEFT JOIN 
                            (select * from spl where employee_id = '.$id.') as B ON (A.user_id = B.employee_id AND DATE(A.jadwal_masuk) = B.spl_create_date)
                            ORDER BY jadwal_masuk ASC
                    '));

        return $jadwal;
    }

    function att_report($finger, $date_start, $date_end){
    
        $report = JadwalShift::where('potongan', '>' ,0)
        ->where('fk_finger', $finger)
        ->whereBetween('jadwal_masuk', [$date_start, $date_end])
        ->sum('potongan');
    }

    function hexdump ($data, $htmloutput = true, $uppercase = false, $return = false)
    {
        // Init

        $hexi   = '';
        $ascii  = '';
        $dump   = ($htmloutput === true) ? '<pre>' : '';
        $offset = 0;
        $len    = strlen($data);
    
        // Upper or lower case hexadecimal

        $x = ($uppercase === false) ? 'x' : 'X';
    
        // Iterate string

        for ($i = $j = 0; $i < $len; $i++)
        {
            // Convert to hexidecimal

            $hexi .= sprintf("%02$x ", ord($data[$i]));
    
            // Replace non-viewable bytes with '.'

            if (ord($data[$i]) >= 32) {
                $ascii .= ($htmloutput === true) ?
                                htmlentities($data[$i]) :
                                $data[$i];
            } else {
                $ascii .= '.';
            }
    
            // Add extra column spacing

            if ($j === 7) {
                $hexi  .= ' ';
                $ascii .= ' ';
            }
    
            // Add row

            if (++$j === 16 || $i === $len - 1) {
                // Join the hexi / ascii output

                $dump .= sprintf("%04$x  %-49s  %s", $offset, $hexi, $ascii);
                
                // Reset vars

                $hexi   = $ascii = '';
                $offset += 16;
                $j      = 0;
                
                // Add newline            

                if ($i !== $len - 1) {
                    $dump .= "\n";
                }
            }
        }
    
        // Finish dump

        $dump .= $htmloutput === true ?
                    '</pre>' :
                    '';
        $dump .= "\n";
    
        // Output method

        if ($return === false) {
            echo $dump;
        } else {
            return $dump;
        }
    }

    function timeDiff($firstTime, $lastTime)
    {

        // convert to unix timestamps
        $firstTime=strtotime($firstTime);
        $lastTime=strtotime($lastTime);

        // perform subtraction to get the difference (in seconds) between times
        $timeDiff=$lastTime-$firstTime;

        // return the difference
        return floor($timeDiff / 3600);
    }

?>
