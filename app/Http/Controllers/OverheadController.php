<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class OverheadController extends Controller
{
    public function getdivision(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $date_start = null;
        $date_end = null;
        $empolyee = Employee::leftJoin('employee_benefits', 'employee_benefits.fk_pegawai', '=', 'employees.user_id')
                            ->where('employees.bm_os', '!=', 2)
                            ->where('employees.is_active', 1);
        
        if($request->input('check') == 1){    
            // Auto
            $empolyee = 'and employee_benefits.fk_status_payment = 1';
        }elseif($request->input('check') == 2){
            // Manual
            $empolyee = 'and employee_benefits.fk_status_payment = 2';
        }else{
            // All
            $empolyee = 'and employee_benefits.fk_status_payment != 0';
        }

        if($request->input('range')){
            $split = explode(" - ", $request->range);
            $start_date = $split[0];
            $end_date = $split[1];
            
            $date_start = Carbon::createFromFormat('m/d/Y H:i:s', $start_date.' '."00:00:00".'')->format('Y-m-d H:i:s');
            $date_end = Carbon::createFromFormat('m/d/Y H:i:s', $end_date.' '."23:59:59".'')->format('Y-m-d H:i:s');

            $first_date = new DateTime($date_start);
            $second_date = new DateTime($date_end);
            $count = $first_date->diff($second_date);
            $kali = ($count->days+1);
        }else{
            // dd('masuk');
            $date_start = '2023-01-01 00:00:00';
            $date_end = '2023-01-01 00:00:00';
            $first_date = new DateTime($date_start);
            $second_date = new DateTime($date_end);
            $count = $first_date->diff($second_date);
            $kali = ($count->days+1);
        }

        $slip_list = DB::select(DB::raw("
            select 
                jadwal_shift.user_id, 
                users.name as nama, 
                employee_benefits.fk_status_payment as status,
                divisions.nama_divisions as divisi,
                CONVERT(float, ROUND((employee_benefits.gaji_pokok*0.033333333*".$kali."),0)) as gaji_pokok,
                CONVERT(float, ROUND((employee_benefits.gaji_tunjangan*1/25*count_tunjangan.hari_tunjangan),0)) as gaji_tunjangan,
                spl.L1,
                spl.amount_l1,
                spl.L2,
                spl.amount_l2,
                potongan_jam,
                amount_potongan_jam,
                potongan_hari,
                amount_potongan_hari  
            from  employees
            LEFT JOIN (select fk_finger, count(jadwal_shift.fk_finger) as hari_tunjangan
                from jadwal_shift where jadwal_shift.jadwal_masuk BETWEEN '$date_start' AND '$date_end'
                AND jadwal_shift.[check] NOT IN(0)
                AND jadwal_shift.[flag] NOT IN(4,5,6,7,8)
                GROUP BY jadwal_shift.fk_finger) as count_tunjangan ON count_tunjangan.fk_finger = employees.fingerprint_id
			LEFT JOIN (select employee_id,sum(l1) as L1,sum(CONVERT(float,1.5*0.005780*gaji_pokok*l1))  as amount_l1,
			sum(l2) as L2,sum(CONVERT(float,2*0.005780*gaji_pokok*l2))  as amount_l2
			from spl,employee_benefits as ben 
			where spl.employee_id=ben.fk_pegawai 
			and spl_create_date between   '$date_start' AND '$date_end' and (amount is not null and amount<>0)
			group by employee_id)  as spl on spl.employee_id=employees.user_id
			LEFT JOIN (select user_id,sum(potongan_jam) as potongan_jam,sum(amount_potongan_jam)  as amount_potongan_jam,sum(potongan_hari) as potongan_hari,sum(amount_potongan_hari) amount_potongan_hari
			from (select 	 jadwal_shift.user_id,		
				case
				when jadwal_shift.[check] = 0 and jadwal_shift.potongan >0
				THEN count(CONVERT(int,jadwal_shift.[check]))  
				else 0
				END as potongan_hari,
				case
				when jadwal_shift.[check] = 0 and jadwal_shift.potongan >0
				THEN sum(CONVERT(float,jadwal_shift.potongan))  
				else 0
				END as amount_potongan_hari,
				case
				when (jadwal_shift.terlambat != 0 and jadwal_shift.potongan >0) 
				THEN sum(CONVERT(float,jadwal_shift.terlambat)) 
				when (jadwal_shift.perbedaan < 0  and jadwal_shift.potongan >0) 
				THEN sum(CONVERT(float,jadwal_shift.perbedaan)) 
				else 0
				END as potongan_jam,
				case
				when (jadwal_shift.terlambat != 0 and jadwal_shift.potongan >0 ) 
				THEN sum(CONVERT(float,jadwal_shift.potongan)) 
				when (jadwal_shift.perbedaan < 0 and jadwal_shift.potongan >0 ) 
				THEN sum(CONVERT(float,jadwal_shift.potongan)) 
				else 0
				END as amount_potongan_jam
				from jadwal_shift
				WHERE jadwal_shift.jadwal_masuk BETWEEN '$date_start' AND '$date_end'
				group By jadwal_shift.terlambat,jadwal_shift.user_id,jadwal_shift.[check],jadwal_shift.potongan,jadwal_shift.perbedaan) as potongan Group BY   user_id ) as pot ON pot.user_id=employees.user_id
            LEFT JOIN jadwal_shift ON employees.user_id = jadwal_shift.user_id
            LEFT JOIN employee_benefits ON employee_benefits.fk_pegawai = employees.user_id
            LEFT JOIN users ON users.id = jadwal_shift.user_id
            LEFT JOIN divisions ON divisions.id = employees.fk_divisi 
            WHERE jadwal_shift.jadwal_masuk BETWEEN '$date_start' AND '$date_end'
            AND employee_benefits.is_active = 1
            ".$empolyee."
            AND employees.is_active = 1
            AND employees.bm_os != 2
            GROUP BY jadwal_shift.user_id, 
                users.name, 
                divisions.nama_divisions, 
                employee_benefits.gaji_tunjangan,
                spl.L1,
                spl.amount_l1,
                spl.L2,  
                spl.amount_l2,
                potongan_jam,
                potongan_hari,
                employee_benefits.gaji_pokok,
                amount_potongan_jam,
                potongan_hari,
                amount_potongan_hari,
                employee_benefits.fk_status_payment,
                count_tunjangan.hari_tunjangan
                "));
        $slip_list = collect($slip_list);


        
        if ($request->ajax())
        {
            return DataTables::of($slip_list)->make(true);
        }


        return view('layouts.backend.pages.hrd.employee.slipgaji.report.payweek')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('employee', $empolyee)
        ;
    }

    public function getdivall(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $date_start = null;
        $date_end = null;
        $empolyee = Employee::where('bm_os', '!=', 2)->where('is_active', 1);

        if($request->input('range2')){
            $split = explode(" - ", $request->range2);
            $start_date = $split[0];
            $end_date = $split[1];
            
            $date_start = Carbon::createFromFormat('m/d/Y H:i:s', $start_date.' '."00:00:00".'')->format('Y-m-d H:i:s');
            $date_end = Carbon::createFromFormat('m/d/Y H:i:s', $end_date.' '."23:59:59".'')->format('Y-m-d H:i:s');

            $first_date = new DateTime($date_start);
            $second_date = new DateTime($date_end);
            $count = $first_date->diff($second_date);
            $kali = ($count->days+1);
        }else{
            // dd('masuk');
            $date_start = '2023-01-01 00:00:00';
            $date_end = '2023-01-01 00:00:00';
            $first_date = new DateTime($date_start);
            $second_date = new DateTime($date_end);
            $count = $first_date->diff($second_date);
            $kali = ($count->days+1);
        }
        $slip_list_2 = DB::select(DB::raw("
        select dept.divisi,
                    count(dept.gaji_pokok) as jumlah,
                    sum(dept.gaji_pokok) as gaji_pokok,
					sum(dept.gaji_tunjangan) as gaji_tunjangan,
					sum(dept.l1) as L1,
					sum(amount_l1) as amount_l1,
					sum(dept.l2) as L2,
					sum(amount_l2) as amount_l2,
					sum(potongan_jam) as potongan_jam,
					sum(amount_potongan_jam) as amount_potongan_jam,
					sum(potongan_hari) as potongan_hari,
					sum(amnt_potongan_hari) as amount_potongan_hari
				from (
				select jadwal_shift.user_id, 
            users.name as nama, employee_benefits.fk_status_payment,
            divisions.nama_divisions divisi,
            CONVERT(float, ROUND((employee_benefits.gaji_pokok*0.033333333*".$kali."),0)) as gaji_pokok,
            CONVERT(float, ROUND((employee_benefits.gaji_tunjangan*1/25*count_tunjangan.hari_tunjangan),0)) as gaji_tunjangan,
			spl.L1,spl.amount_l1,spl.L2,  spl.amount_l2,potongan_jam,amount_potongan_jam,potongan_hari,amnt_potongan_hari  
            from  employees 
            LEFT JOIN (select fk_finger, count(jadwal_shift.fk_finger) as hari_tunjangan
                from jadwal_shift where jadwal_shift.jadwal_masuk BETWEEN '$date_start' AND '$date_end'
                AND jadwal_shift.[check] NOT IN(0)
                AND jadwal_shift.[flag] NOT IN(4,5,6,7,8)
                GROUP BY jadwal_shift.fk_finger) as count_tunjangan ON count_tunjangan.fk_finger = employees.fingerprint_id
			LEFt JOIN (select employee_id,sum(l1) as L1,sum(CONVERT(float,1.5*0.005780*gaji_pokok*l1))  as amount_l1,
			sum(l2) as L2,sum(CONVERT(float,2*0.005780*gaji_pokok*l2))  as amount_l2
			from spl,employee_benefits as ben 
			where spl.employee_id=ben.fk_pegawai 
			and spl_create_date between   '$date_start' AND '$date_end' and (amount is not null and amount<>0)
			group by employee_id)  as spl on spl.employee_id=employees.user_id
			LEFT JOIN (select user_id,sum(potongan_jam) as potongan_jam,sum(amount_potongan_jam)  as amount_potongan_jam,sum(potongan_hari) as potongan_hari,sum(amnt_potongan_hari) amnt_potongan_hari
			from (select 	 jadwal_shift.user_id,		
				case
				when jadwal_shift.[check] = 0 and jadwal_shift.potongan >0
				THEN count(CONVERT(int,jadwal_shift.[check]))  
				else 0
				END as potongan_hari,
				case
				when jadwal_shift.[check] = 0 and jadwal_shift.potongan >0
				THEN sum(CONVERT(float,jadwal_shift.potongan))  
				else 0
				END as amnt_potongan_hari,
				case
				when (jadwal_shift.terlambat != 0 and jadwal_shift.potongan >0) 
				THEN sum(CONVERT(float,jadwal_shift.terlambat)) 
				when (jadwal_shift.perbedaan < 0  and jadwal_shift.potongan >0) 
				THEN sum(CONVERT(float,jadwal_shift.perbedaan)) 
				else 0
				END as potongan_jam,
				case
				when (jadwal_shift.terlambat != 0 and jadwal_shift.potongan >0 ) 
				THEN sum(CONVERT(float,jadwal_shift.potongan)) 
				when (jadwal_shift.perbedaan < 0 and jadwal_shift.potongan >0 ) 
				THEN sum(CONVERT(float,jadwal_shift.potongan)) 
				else 0
				END as amount_potongan_jam
				from jadwal_shift
				WHERE jadwal_shift.jadwal_masuk BETWEEN '$date_start' AND '$date_end'
				group By jadwal_shift.terlambat,jadwal_shift.user_id,jadwal_shift.[check],jadwal_shift.potongan,jadwal_shift.perbedaan) as potongan Group BY   user_id ) as pot ON pot.user_id=employees.user_id
            LEFT JOIN jadwal_shift ON employees.user_id = jadwal_shift.user_id
            LEFT JOIN employee_benefits ON employee_benefits.fk_pegawai = employees.user_id
            LEFT JOIN users ON users.id = jadwal_shift.user_id
            LEFT JOIN divisions ON divisions.id = employees.fk_divisi 
            WHERE jadwal_shift.jadwal_masuk BETWEEN '$date_start' AND '$date_end'
            AND employee_benefits.is_active = 1
            AND employees.is_active = 1
            AND employees.bm_os != 2
            GROUP BY 
                jadwal_shift.user_id, 
                users.name, 
                divisions.nama_divisions, 
                employee_benefits.gaji_tunjangan,
                spl.L1,
                spl.amount_l1,
                spl.L2,  
                spl.amount_l2,
                potongan_jam,
                potongan_hari,
                employee_benefits.gaji_pokok,
                amount_potongan_jam,
                potongan_hari,
                amnt_potongan_hari,
                employee_benefits.fk_status_payment,
                count_tunjangan.hari_tunjangan
		) as dept 
			group by dept.divisi"));
        $slip_list_2 = collect($slip_list_2);

        if ($request->ajax())
        {
            return DataTables::of($slip_list_2)->make(true);
        }


        return view('layouts.backend.pages.hrd.employee.slipgaji.report.payweek')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('employee', $empolyee)
        ;
    }
}
