<?php

namespace App\Http\Controllers;

use App\Exports\PayslipExport;
use App\Models\Benefits;
use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\ManualPayrolls;
use App\Models\Payroll;
use App\Models\PayrollCopy;
use App\Models\PayrollGaji;
use App\Models\Period;
use App\Models\Pinjaman;
use App\Models\Setting;
use App\Models\SlipGaji;
use App\Models\Spl;
use App\Models\Tabungan;
use App\Models\UserSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $date_start = null;
        $date_end = null;
        $depart = Department::all()->where('is_active',1);

        $slip = new Payroll();
        $slip_list = Payroll::all();
        $period_slip = Period::where('is_active', 1)->get();

        if ($request->ajax())
        {
            return DataTables::of($slip_list)
                ->addIndexColumn()
                ->editColumn('slip_keterangan', function (Payroll $slip) {
                    return $slip->slip_keterangan;
                })
                ->editColumn('date_start', function (Payroll $slip) {
                    return Carbon::parse($slip->date_start)->format('d/M/Y');
                })
                ->editColumn('date_end', function (Payroll $slip) {
                    return Carbon::parse($slip->date_end)->format('d/M/Y');
                })
                ->editColumn('jumlah_slip', function (Payroll $slip) {
                    return $slip->jumlah_slip;
                })
                ->addColumn('action', function (Payroll $slip) {
                    return "
                    <a href=". route('payroll.detail', $slip->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Detail'><i class='icofont icofont-eye'></i></a>&nbsp;
                ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.employee.slipgaji.slipgaji')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('date_start', $date_start)
        ->with('date_end', $date_end)
        ->with('depart', $depart)
        ->with('slip', $slip)
        ->with('period_slip', $period_slip);
    }

    public function create(Request $request){

        $request->validate([
            'slip_keterangan' => 'required',
            'slip_period' => 'required',
            'slip_id' => 'required',
        ]);

        try{
        
            
            $slip_id = $request->slip_id;
            $slip_period = $request->slip_period;

            $filter_period = Period::find($slip_period);
            
            $filter_start = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($filter_period->period_start))->format('Y-m-d H:i:s');
            $filter_end = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($filter_period->period_end))->format('Y-m-d H:i:s');

            $res_filter = Payroll::whereDate('date_start', [$filter_start, $filter_end])->first();

            if($res_filter != null){
                return back()->with('warning', 'Already Exist Slip');
            }
            if($slip_id == null || $slip_period == 0){
                return back()->with('warning', 'ID Slip Karyawan Tidak Boleh Kosong');
            }

            DB::beginTransaction();
            $jumlah_slip = count($slip_id);
            $period = Period::find($slip_period);

            $start = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($period->period_start))->format('Y-m-d');
            $end = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($period->period_end))->format('Y-m-d');

            $end_second = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($period->period_end))->format('Y-m-d H:i:s');
            $period = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($period->period_start))->format('M-Y');
            
            $date_start = Carbon::parse($start)->toDateTimeString();
            $date_end = Carbon::parse($end)->toDateTimeString();

            $date_end_second = Carbon::parse($end_second)->toDateTimeString();

            if($request->slip_id != null){

                $payroll = new Payroll();
                $payroll->slip_keterangan = $period;
                $payroll->date_start  = $start;
                $payroll->date_end = $end;
                $payroll->jumlah_slip = $jumlah_slip;
                $payroll->save();

                if(!$payroll){
                    return back()->with('warning', 'Eror '.$payroll.' Kesalahan');
                }

                foreach($slip_id as $slip){
                    // Employee Detail
                    $employ = Employee::where('user_id', $slip)->first();

                    $divisi = Division::where('id', $employ->fk_divisi)->first();

                    // Benfit
                    $benefit = Benefits::where('fk_pegawai', $employ->user_id)->first();

                    // Loan
                    $loan_koperasi = Pinjaman::where('employee_id', $employ->id)
                                    ->where('jenis_pinjaman', 1)
                                    ->where('status', 0)
                                    ->first();
                    // Pinjaman
                    $loan_perusahaan = Pinjaman::where('employee_id', $employ->id)
                                    ->where('jenis_pinjaman', 2)
                                    ->where('status', 0)
                                    ->first();
                    // Denda
                    $loan_denda = Pinjaman::where('employee_id', $employ->id)
                                    ->where('jenis_pinjaman', 3)
                                    ->where('status', 0)
                                    ->first();

                    // Pinjaman Perusahaan
                    if(is_null($loan_koperasi)) {
                        $loan_kop = 0;
                    }else{
                        $loan_kop = $loan_koperasi->jumlah_cicilan;
                        if($loan_koperasi->cicilan !=  $loan_koperasi->banyak_cicilan){
                            if($loan_koperasi->jumlah_pinjaman_terbayar > 0){
                                $loan_koperasi->jumlah_pinjaman_terbayar = ($loan_koperasi->jumlah_pinjaman_terbayar + $loan_koperasi->jumlah_cicilan);
                                $loan_koperasi->cicilan = ($loan_koperasi->cicilan + 1);
                                $sum = ($loan_koperasi->jumlah_pinjaman_terbayar + $loan_koperasi->jumlah_cicilan);
                                // check Status
                                if($sum > $loan_koperasi->jumlah_pinjaman_awal){
                                    $loan_koperasi->status = 1;        
                                }
                            }else{
                                $loan_koperasi->jumlah_pinjaman_terbayar = +$loan_koperasi->jumlah_cicilan;
                                $loan_koperasi->cicilan = +1;
                            }
                        }else{
                            $loan_koperasi->status = 1;
                        }
                        $loan_koperasi->save();
                    }

                    // Pinjaman Perusahaan
                    if(is_null($loan_perusahaan)) {
                        $loan_per = 0;
                    }else{
                        $loan_per = $loan_perusahaan->jumlah_cicilan;
                        if($loan_perusahaan->cicilan !=  $loan_perusahaan->banyak_cicilan){
                            if($loan_perusahaan->jumlah_pinjaman_terbayar > 0){
                                $loan_perusahaan->jumlah_pinjaman_terbayar = ($loan_perusahaan->jumlah_pinjaman_terbayar + $loan_perusahaan->jumlah_cicilan);
                                $loan_perusahaan->cicilan = ($loan_perusahaan->cicilan + 1);
                                // check status
                                $sum = ($loan_perusahaan->jumlah_pinjaman_terbayar + $loan_perusahaan->jumlah_cicilan);
                                if($sum > $loan_perusahaan->jumlah_pinjaman_awal){
                                    $loan_perusahaan->status = 1;        
                                }
                            }else{
                                $loan_perusahaan->jumlah_pinjaman_terbayar = +$loan_perusahaan->jumlah_cicilan;
                                $loan_perusahaan->cicilan = +1;
                            }
                        }else{
                            $loan_perusahaan->status = 1;
                        }
                        $loan_perusahaan->save();
                    }

                    // Denda Perusahaan
                    if(is_null($loan_denda)) {
                        $loan_den = 0;
                    }else{
                        $loan_den = $loan_denda->jumlah_cicilan;
                        if($loan_denda->cicilan !=  $loan_denda->banyak_cicilan){
                            if($loan_denda->jumlah_pinjaman_terbayar > 0){
                                $loan_denda->jumlah_pinjaman_terbayar = ($loan_denda->jumlah_pinjaman_terbayar + $loan_denda->jumlah_cicilan);
                                $loan_denda->cicilan = ($loan_denda->cicilan + 1);

                                $sum = ($loan_denda->jumlah_pinjaman_terbayar + $loan_denda->jumlah_cicilan);
                                if($sum > $loan_denda->jumlah_pinjaman_awal){
                                    $loan_denda->status = 1;        
                                }
                            }else{
                                $loan_denda->jumlah_pinjaman_terbayar = +$loan_denda->jumlah_cicilan;
                                $loan_denda->cicilan = +1;
                            }
                        }else{
                            $loan_denda->status = 1;
                        }
                        $loan_denda->save();
                    }

                    try{

                        // Manual Payroll
                        $manual_deduction = ManualPayrolls::where('employee_id', $employ->id)
                                            ->where('type', 0)
                                            ->where('is_active', 1)
                                            ->whereBetween('month_periode', [$date_start, $date_end])
                                            ->sum('value');

                        $manual_benefit = ManualPayrolls::where('employee_id', $employ->id)
                                            ->where('type', 1)
                                            ->where('is_active', 1)
                                            ->whereBetween('month_periode', [$date_start, $date_end])
                                            ->sum('value');
                        $tunj_pot = DB::select(DB::raw('select * from jadwal_shift where jadwal_masuk BETWEEN '.$start.' AND '.$end.' AND jadwal_shift.[check] = 0 AND (flag = 4 OR flag = 5 OR flag = 6 OR flag = 7 OR flag = 8 OR flag = 0)
                                                            AND fk_finger = '.$employ->fingerprint_id.';'));

                        $att_report = JadwalShift::where('potongan', '>' ,0)
                                            ->where('fk_finger', $employ->fingerprint_id)
                                            ->whereBetween('jadwal_masuk', [$date_start, $date_end_second])
                                            ->sum('potongan');

                        $spl_sum = Spl::where('amount', '>' ,0)
                                            ->where('employee_id', $employ->user_id)
                                            ->where('spl_status', 2)
                                            ->where('is_active', 0)
                                            ->whereBetween('spl_create_date', [$date_start, $date_end])
                                            ->sum('amount');

                        $tunjangan_pot = count($tunj_pot);
                        if($tunjangan_pot != 0){
                            $potongan_tunjangan = ($tunjangan_pot * ((1/25) * $benefit->gaji_tunjangan)); 
                            $jpk = ($benefit->bpjs + $benefit->jamsostek);
                            $bruto = (($benefit->gaji_pokok + $benefit->gaji_tunjangan + $spl_sum + $manual_benefit) - ((float)$att_report + $potongan_tunjangan));
                            $pph_sum = pph($bruto, $employ->user_id, $jpk);    
                        }else{
                            $potongan_tunjangan = 0;
                            $jpk = ($benefit->bpjs + $benefit->jamsostek);
                            $bruto = (($benefit->gaji_pokok + $benefit->gaji_tunjangan + $spl_sum + $manual_benefit) - (float)$att_report);
                            $pph_sum = pph($bruto, $employ->user_id, $jpk);
                        }
                        
                        Tabungan::create([
                            'employee_id' => $employ->id,
                            'finger_id' => $employ->fingerprint_id,
                            'date_tabung'=> $date_start,
                            'tabungan_nominal'=> $benefit->tabungan_koperasi,
                        ]);
                        
                        

                    }catch (ModelNotFoundException $e) {
                        Report($e);
                        return back()->with('warning', 'Eror '.$slip.' Kesalahan');
                    }

                    // dd($benefit->tabungan_koperasi);

                    // Potongan Serikat
                    $serikat = Setting::find(46);
                    $payroll_id = $payroll->id;
                    $spl_total = (float)$spl_sum;
                    $att_total = (float)$att_report;
                    $final = ((($benefit->gaji_tunjangan + $benefit->gaji_pokok + $spl_total + $manual_benefit - $potongan_tunjangan)) - (($loan_kop + $loan_per + $loan_den + $att_total + $manual_deduction)+($benefit->pph + $benefit->jamsostek + $benefit->bpjs + $benefit->tabungan_koperasi + $serikat->value)));

                    $payroll_detail = PayrollGaji::create([
                        'payroll_id' => $payroll_id,
                        'employee_id' => $employ->user_id,
                        'department_id' => $employ->fk_department_id,
                        'benefit_id' => $benefit->fk_pegawai,
                        'pinjaman_id' => $employ->user_id,
                        'salary' => $benefit->gaji_pokok,
                        'amount' => $spl_total,
                        'allowance' => $benefit->gaji_tunjangan,
                        'deduction' => (
                            ($loan_kop)+
                            ($loan_per)+
                            ($loan_den)+
                            ($att_total)+
                            ($pph_sum + $benefit->jamsostek + $benefit->bpjs + $benefit->tabungan_koperasi + $serikat->value)
                        ),
                        'manual_deduction' => ($manual_deduction != null ? $manual_deduction : 0),
                        'manual_benefits' => ($manual_benefit != null ? $manual_benefit : 0),
                        'koperasi' => ($loan_kop != null ? $loan_kop : 0),
                        'denda' => ($loan_den != null ? $loan_den : 0),
                        'perusahaan' => ($loan_per != null ? $loan_per : 0),
                        'payroll_stat' => ($benefit->gaji_pokok != null ? 2 : 1),
                        'pph' => ($pph_sum != null ? $pph_sum : 0),
                        'att_total' => ($att_total != null ? $att_total : 0),
                        'final_sallary' => $final,
                        'potongan_tunjangan' => ($potongan_tunjangan != null ? $potongan_tunjangan : 0),
                        'cost_center' => $divisi->cost_center_code,
                    ]);
                    
                    PayrollCopy::create([
                        'payroll_id' => $payroll_id,
                        'employee_id' => $employ->user_id,
                        'department_id' => $employ->fk_department_id,
                        'benefit_id' => $benefit->fk_pegawai,
                        'pinjaman_id' => $employ->user_id,
                        'salary' => $benefit->gaji_pokok,
                        'amount' => $spl_total,
                        'allowance' => $benefit->gaji_tunjangan,
                        'deduction' => (
                            ($loan_kop)+
                            ($loan_per)+
                            ($loan_den)+
                            ($att_total)+
                            ($benefit->pph + $benefit->jamsostek + $benefit->bpjs + $benefit->tabungan_koperasi + $serikat->value)
                        ),
                        'manual_deduction' => ($manual_deduction != null ? $manual_deduction : 0),
                        'manual_benefits' => ($manual_benefit != null ? $manual_benefit : 0),
                        'koperasi' => ($loan_kop != null ? $loan_kop : 0),
                        'denda' => ($loan_den != null ? $loan_den : 0),
                        'perusahaan' => ($loan_per != null ? $loan_per : 0),
                        'payroll_stat' => ($benefit->gaji_pokok != null ? 2 : 1),
                        'pph' => ($pph_sum != null ? $pph_sum : 0),
                        'att_total' => ($att_total != null ? $att_total : 0),
                        'final_sallary' => $final,
                        'potongan_tunjangan' => ($potongan_tunjangan != null ? $potongan_tunjangan : 0),
                        'cost_center' => $divisi->cost_center_code,
                    ]);

                    if(!$payroll_detail){
                        return back()->with('warning', 'Eror '.$payroll.' Kesalahan');
                    }         
                }
            }
        }catch (Exception $e) {
            Report($e);
            // Rollback and then redirect
            // back to form with errors
            DB::rollback();
            return redirect()->back()
                ->withErrors($e->getMessage())
                ->withInput();
        }
        DB::commit();
        return redirect()->route('payroll.index')->with('success', 'Payroll data '.$request->slip_keterangan.' has been created');
    }

    public function getlist(Request $request){
        // dd($request->departement_id);
        // $emp_id =  Auth::user()->employee_id;
        // $res = Employee::where('id',$emp_id)->first();

        $data = Employee::all()
        ->where('is_active', 1);

        if($request->input('department_id') == 0){
            // dd('masuk');
            $data = $data->whereNotNull('fk_department_id');
        }else{
            $data = $data->where('fk_department_id', $request->department_id);
        }
            if ($request->ajax()) {
            return DataTables::of($data)
            ->editColumn('slip_id', function (Employee $slip_gaji) {
                return $slip_gaji->id;
            })
            ->editColumn('nik', function (Employee $slip_gaji) {
                return $slip_gaji->nik;
            })
            ->editColumn('name', function (Employee $slip_gaji) {
                return $slip_gaji->username->name;
            })
            ->editColumn('department', function (Employee $slip_gaji) {
                return $slip_gaji->departments->nama_department;
            })
            ->editColumn('divisi', function (Employee $slip_gaji) {
                return $slip_gaji->divisi->nama_divisions;
            })
            ->editColumn('is_shift', function (Employee $slip_gaji) {
                return $slip_gaji->shifter->group;
            })
            ->rawColumns([
                'slip_id',
            ])
            ->make(true);
        }
    }

    public function getreport(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $period = Period::all();
        
        $period_now = Period::latest()->first();
        $data_table = PayrollGaji::select(
                                            'payroll_gaji.id',
                                            'payroll.date_start',
                                            'payroll.date_end',
                                            'payroll_gaji.payroll_id',
                                            'payroll_gaji.employee_id',
                                            'payroll_gaji.department_id',
                                            'payroll_gaji.benefit_id',
                                            'payroll_gaji.pinjaman_id',
                                            'payroll_gaji.salary',
                                            'payroll_gaji.amount',
                                            'payroll_gaji.allowance',
                                            'payroll_gaji.deduction',
                                            'payroll_gaji.manual_deduction',
                                            'payroll_gaji.manual_benefits',
                                            'payroll_gaji.final_sallary',
                                            'payroll_gaji.cost_center',
                                            'payroll_gaji.koperasi',
                                            'payroll_gaji.denda',
                                            'payroll_gaji.perusahaan',
                                            'payroll_gaji.pph',
                                            'payroll_gaji.payroll_stat',
                                            'payroll_gaji.att_total'
                                            )
        ->leftJoin('payroll', 'payroll.id', '=', 'payroll_gaji.payroll_id' )->get();

        if($request->input('check') == 0){
            // Manual
            $data_table = $data_table->whereNotNull('salary');
        }elseif($request->input('check') == 1){
            // Auto
            $data_table = $data_table->where('payroll_stat', '==', 1);
        }else{
            $data_table = $data_table->where('payroll_stat', '==', 2);
        }
        
        // Periode
        if($request->input('period_id') == 0){
            $data_table = $data_table->whereNotNull('payroll_gaji.payroll_id');
        }else{
            $periodes = Period::find($request->period_id);
            $parse_format = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($periodes->period_start))->format('Y-m-d');
            $data_table = $data_table->where('payroll.date_start', '=', $parse_format);
        }

        if ($request->ajax()) {
            return DataTables::of($data_table)
            // ->addIndexColumn()
            ->editColumn('ID', function (PayrollGaji $report) {
                return $report->id;
            })
            ->editColumn('nik', function (PayrollGaji $report) {
                return $report->employee->nik;
            })
            ->editColumn('name', function (PayrollGaji $report) {
                return $report->usersname->name;
            })
            ->editColumn('department', function (PayrollGaji $report) {
                return $report->employee->departments->nama_department;
            })
            ->editColumn('division', function (PayrollGaji $report) {
                return $report->employee->divisi->nama_divisions;
            })
            ->editColumn('cost_center', function (PayrollGaji $report) {
                return $report->cost_center;
            })
            ->editColumn('salary', function (PayrollGaji $report) {
                return rupiah_angka($report->salary);
            })
            ->editColumn('amount', function (PayrollGaji $report) {
                return rupiah_angka($report->amount);
            })
            ->editColumn('allowance', function (PayrollGaji $report) {
                return rupiah_angka($report->allowance);
            })
            ->editColumn('deduction', function (PayrollGaji $report) {
                return rupiah_angka($report->deduction);
            })
            ->editColumn('manual_deduction', function (PayrollGaji $report) {
                return rupiah_angka($report->manual_deduction);
            })
            ->editColumn('manual_benefits', function (PayrollGaji $report) {
                return rupiah_angka($report->manual_benefits);
            })
            ->editColumn('is_shift', function (PayrollGaji $report) {
                return $report->employee->shifter->group;
            })
            ->editColumn('period', function (PayrollGaji $report) {
                $period = Carbon::parse($report->payroll->date_start)->format('M/Y');
                return $period;
            })
            ->addColumn('action', function (PayrollGaji $report) { 
                if($report->salary == 0){
                    return "";
                }else{
                    return "
                    <a href=". route('payroll.report', $report->id) ." target='_blank' class='example-popover btn btn-xs btn-primary' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Print Slip'><i class='icofont icofont-file'></i></a>&nbsp;
                    <a href=". route('payroll.mail', $report->id) ." target='_blank' class='example-popover btn btn-xs btn-danger' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Print Slip'><i class='icofont icofont-mail'></i></a>&nbsp;";
                }
            })
            ->editColumn('payroll_stat', function (PayrollGaji $report) {
                return $report->payroll_stat;
            })
            ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.report.report')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('data_table', $data_table)
        ->with('period', $period)
        ->with('period_now', $period_now)
        ;
    }

    public function getslip(){
        
    }

    public function periodindex(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $date_start = null;
        $date_end = null;
        $date_send = null;
        $period = new Period();
        $data_table = Period::all();

        if ($request->ajax()) {
            return DataTables::of($data_table)
            ->addIndexColumn()
            ->editColumn('period_name', function (Period $report) {
                return $report->period_name;
            })
            ->editColumn('period_start', function (Period $report) {
                $period_start = Carbon::parse($report->period_start)->format('d/M/Y');
                return $period_start;
                
            })
            ->editColumn('period_end', function (Period $report) {
                $period_end = Carbon::parse($report->period_end)->format('d/M/Y');
                return $period_end;
            })
            ->editColumn('period_send', function (Period $report) {
                $period_send = Carbon::parse($report->period_send)->format('d/M/Y');
                return $period_send;
            })
            ->editColumn('is_active', function (Period $report) {
                return $report->is_active;
            })
            ->addColumn('action', function (Period $report) {
                return "
                <a href=". route('period.edit', $report->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Detail'><i class='icofont icofont-pencil'></i></a>&nbsp;
            ";
            })
            ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.slipgaji.periode')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('date_start', $date_start)
        ->with('date_end', $date_end)
        ->with('date_send', $date_send)
        ->with('period', $period)
        ;
    }

    public function periodcreate(Request $request){
        $request->validate([
            'period_start' => 'required',
            'period_end' => 'required',
            'send_period' => 'required',
        ]);

        $start_period = Carbon::createFromFormat('m/d/Y', $request->period_start)->format('Y-m-d');
        $end_period = Carbon::createFromFormat('m/d/Y', $request->period_end)->format('Y-m-d');
        $period = Carbon::createFromFormat('m/d/Y', $request->period_end)->format('M-Y');
        $send_period = Carbon::createFromFormat('m/d/Y', $request->send_period)->format('Y-m-d');
        $check_start = Carbon::parse($start_period)->toDateTimeString();
        $check_end = Carbon::parse($end_period)->toDateTimeString();
        $check = Period::where('period_start', [$check_start, $check_end])
                        ->first();

        if($check!=null){
            return back()->with('warning', 'Period exist');
        }
    
        try{
            Period::create([
                'period_name' => $period,
                'period_start'  => $start_period,
                'period_end' => $end_period,
                'period_send' => $send_period,
            ]);    
            return back()->with('success', 'Period Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Period already exist');
        }
    }

    public function periodedit(Period $period){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $period = Period::where('id', $period->id)->first();
        $date_start = Carbon::parse($period->period_start)->format('m/d/Y');
        $date_end =  Carbon::parse($period->period_end)->format('m/d/Y');
        $date_send = Carbon::parse($period->period_send)->format('m/d/Y');

        return view('layouts.backend.pages.hrd.employee.slipgaji.periode-edit', [
            'period' => $period,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'date_start' => $date_start,
            'date_end' => $date_end,
            'date_send' => $date_send,
        ]);
    }

    public function periodstore(Request $request){
        $validate = request()->validate([
            'period_start' => 'required',
            'period_end' => 'required',
            'send_period' => 'required',
        ]);
        $ide = $request->ide;
        $start_period = Carbon::createFromFormat('m/d/Y', $request->period_start)->format('Y-m-d');
        $end_period = Carbon::createFromFormat('m/d/Y', $request->period_end)->format('Y-m-d');
        $period = Carbon::createFromFormat('m/d/Y', $request->period_end)->format('M-Y');
        $send_period = Carbon::createFromFormat('m/d/Y', $request->send_period)->format('Y-m-d');

        if($ide == null){
            return back()->with('warning', 'Empty Period exist');
        }

        if(!$validate){
            return redirect()->route('period.index')->with('danger', 'Period Exist');
        }else{
            $periode = Period::find($ide);
            $periode->period_name = $period;
            $periode->period_start = $start_period;
            $periode->period_end = $end_period;
            $periode->period_send = $send_period;
            $periode->is_active = $request->is_active;
            $periode->save();

            return redirect()->route('period.index')->with('success', 'Period Updated Succesfull');
        }
    }

    public function cetak_pdf(PayrollGaji $payroll)
    {
        $slip = PayrollGaji::leftJoin('payroll', 'payroll.id', '=', 'payroll_gaji.payroll_id' )
                            ->where('payroll_gaji.id', $payroll->id)->first();

        $start = Carbon::parse($slip->date_start)->toDateTimeString();
        $end = Carbon::parse($slip->date_end)->toDateTimeString();

        //dd($start, $end, $slip->employee_id);
        $absen = DB::select(
            DB::raw("select * from 
            (select * from jadwal_shift where user_id = ".$slip->employee_id." and jadwal_masuk between '2022-12-22 00:00:00' and '2023-01-23 23:59:00') as A LEFT JOIN (select * from spl where employee_id =  $slip->employee_id AND spl_create_date BETWEEN '2022-12-22 00:00:00' AND '2023-01-23 23:59:00') as B 
            ON (A.user_id = B.employee_id AND A.jadwal_masuk = B.spl_create_date) ORDER BY jadwal_masuk ASC ")); 

        //  dd($absen);

        $slip_detail = pegawai_detail_slip($slip->employee_id);

        $att_report = JadwalShift::where('potongan', '>' ,0)
                ->where('fk_finger', $slip_detail->fingerprint_id)
                ->whereBetween('jadwal_masuk', [$start, $end])
                ->sum('potongan');
        
        $start_spl = Carbon::createFromFormat('Y-m-d H:i:s', $slip->date_start.' '."00:00:00")->toDateString();
        $end_spl = Carbon::createFromFormat('Y-m-d H:i:s',  $slip->date_end.' '."00:00:00")->toDateString();

        $spl_sum = Spl::where('amount', '>' ,0)
                    ->where('employee_id', $slip->employee_id)
                    ->whereBetween('spl_create_date', [$start_spl, $end_spl])
                    ->sum('jumlah_jam');

        // Benfit
        $benefit = Benefits::where('fk_pegawai', $slip_detail->user_id)->first();
        $serikat = Setting::find(46);

        return View('layouts.backend.pages.hrd.employee.slipgaji.report.payslip', [
            "payroll"=>$payroll,
            "slip"=>$slip,
            "slip_detail"=>$slip_detail,
            "absen"=>$absen,
            "benefit"=>$benefit,
            "serikat"=>$serikat,
            "att_report"=>$att_report,
            "spl_sum"=>$spl_sum,
        ]);
    }

    public function cetak_kertas(PayrollGaji $payroll)
    {
        $slip = PayrollGaji::leftJoin('payroll', 'payroll.id', '=', 'payroll_gaji.payroll_id' )
                            ->where('payroll_gaji.id', $payroll->id)->first();

        $start = Carbon::createFromFormat('Y-m-d H:i:s', $slip->date_start.' '."00:00:00")->toDateTimeString();
        $end = Carbon::createFromFormat('Y-m-d H:i:s', $slip->date_end.' '."00:00:00")->toDateTimeString();

        $absen = JadwalShift::leftJoin('spl', 'spl.spl_create_date', '=', 'DATE(jadwal_shift.jadwal_masuk)')
                            // ->whereBetween('jadwal_shift.jadwal_masuk', [$start, $end])
                            // ->where('user_id', $slip->employee_id)
                            // ->where('check', '==', 0)
                            ->get();

        $slip_detail = pegawai_detail_slip($slip->employee_id);
        $deduction = deduction($slip->employee_id, $slip->employee_id, $slip->employee_id);

        $att_report = JadwalShift::where('potongan', '>' ,0)
                ->where('fk_finger', $slip_detail->fingerprint_id)
                ->whereBetween('jadwal_masuk', [$start, $end])
                ->sum('potongan');
        
        $start_spl = Carbon::createFromFormat('Y-m-d H:i:s', $slip->date_start.' '."00:00:00")->toDateString();
        $end_spl = Carbon::createFromFormat('Y-m-d H:i:s',  $slip->date_end.' '."00:00:00")->toDateString();

        $spl_sum = Spl::where('amount', '>' ,0)
                    ->where('employee_id', 440)
                    ->whereBetween('spl_create_date', [$start_spl, $end_spl])
                    ->sum('jumlah_jam');
        // dd($spl_sum);
        // Benfit
        $benefit = Benefits::where('fk_pegawai', $slip_detail->user_id)->first();
        $serikat = Setting::find(46);

        // return View('layouts.backend.pages.hrd.employee.slipgaji.payslip', [
        //     "payroll"=>$payroll,
        //     "slip"=>$slip,
        //     "slip_detail"=>$slip_detail,
        //     "absen"=>$absen,
        //     "deduction"=>$deduction,
        //     "benefit"=>$benefit,
        //     "serikat"=>$serikat,
        //     "att_report"=>$att_report,
        //     "spl_sum"=>$spl_sum,
        // ]);
        
        $pdf = Pdf::loadView('layouts.backend.pages.hrd.employee.slipgaji.report.payslippdf', [
            'payroll'=>$payroll,
            'slip'=>$slip,
            'slip_detail'=>$slip_detail,
            'absen'=>$absen,
            'deduction'=>$deduction,
            'benefit'=>$benefit,
            'serikat'=>$serikat,
            'att_report'=>$att_report,
            'spl_sum'=>$spl_sum,
        ]);
        $pdf->setPaper('A4', 'landscape');
        // download PDF file with download method
        return $pdf->stream('pdf_slip_'.$start_spl.'.pdf');
    }

    public function editpayslip(){
        // dd('masuk');
    }

    public function editreport(Request $request){
        $request->validate([
            'salary' => 'required',
            'allowance' => 'required',
            'deduction' => 'required'
        ]);

        try{
            $salary = floatval(rtrim(str_replace(".", "", $request->salary), ','));
            $amount =  floatval(rtrim(str_replace(".", "", $request->amount), ','));
            $allowance =  floatval(rtrim(str_replace(".", "", $request->allowance), ','));
            $deduction =  floatval(rtrim(str_replace(".", "", $request->deduction), ','));
            $manual_deduction =  floatval(rtrim(str_replace(".", "", $request->manual_deduction), ','));
            $manual_benefits =  floatval(rtrim(str_replace(".", "", $request->manual_benefits), ','));

            $find = PayrollGaji::find($request->ID);
            $find->salary = $salary;
            $find->amount = $amount;
            $find->allowance = $allowance;
            $find->deduction = $deduction;
            $find->manual_deduction = $manual_deduction;
            $find->manual_benefits = $manual_benefits;
            $find->save();

            return true;
        }catch (Exception $e){
            Report($e);
            return false;
        }
    }

    public function fileExportBCA($slug)
    {
        $date = date("d-m-Y");
        // dd($date);
        return Excel::download(new PayslipExport, 'format-bca-'.$date.'.'.$slug);
    }

    public function cetak_pdf_all(){
        $month = date('m');
        $slip = PayrollGaji::leftJoin('payroll', 'payroll.id', '=', 'payroll_gaji.payroll_id' )
                            ->whereMonth('payroll.created_at', '=', $month)
                            ->get();

        $spbm = Setting::find(46);
        return View('layouts.backend.pages.hrd.employee.slipgaji.report.payslipall', [
            "slip"=>$slip,
            "spbm"=>$spbm,
        ]);
    }
}
