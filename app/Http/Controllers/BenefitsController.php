<?php

namespace App\Http\Controllers;

use App\Exports\SallaryExport;
use App\Exports\SallaryExportAuto;
use App\Exports\SallaryExportHr;
use App\Imports\SallaryImport;
use App\Imports\SallaryImportAuto;
use App\Imports\SallaryImportHr;
use App\Models\Bank;
use App\Models\Benefits;
use App\Models\Department;
use App\Models\Employee;
use App\Models\GroupPm;
use App\Models\PayrollMethod;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserSetting;
use Carbon\Carbon;
use Closure;
use Illuminate\Auth\Access\Gate;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Contracts\Role;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class BenefitsController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $ben = New Benefits();
        $employee = Benefits::all();
        $depart = Department::all()->where('is_active',1);
        $payment = PayrollMethod::all();
        $bank = Bank::all();
        $users = New User();
        $edit = 0;

        if($request->input('check') == 0){     
            $employee = $employee->whereNotNull('fk_status_payment');
        }elseif($request->input('check') == 1){
            // Auto == 1
            $employee = $employee->where('fk_status_payment', 1);
        }elseif($request->input('check') == 2){
            // Manual == 2
            $employee = $employee->where('fk_status_payment', 2);
        }elseif($request->input('check') == 3){
            // Pilar == 3
            $employee = $employee->where('fk_status_payment', 3);
        }

        if($request->input('check2') == 0){     
            // All
            $employee = $employee->whereNotNull('is_active');
        }elseif($request->input('check2') == 1){
            // Not Active
            $employee = $employee->where('is_active', 1);
        }elseif($request->input('check2') == 2){
            $employee = $employee->where('is_active', 0);
        }

        if ($request->ajax())
        {
            return DataTables::of($employee)
                // ->addIndexColumn()
                ->editColumn('ID', function (Benefits $ben) {
                    return $ben->id;
                })
                ->editColumn('nik', function (Benefits $ben) {
                    return $ben->employee->nik;
                })
                ->editColumn('name', function (Benefits $ben) {
                    return $ben->users->name;
                })
                ->editColumn('payment', function (Benefits $ben) {
                    return $ben->fk_status_payment;
                })
                ->editColumn('costing', function (Benefits $ben) {
                    return $ben->employee->divisi->cost_center_code;
                })
                ->editColumn('bank', function (Benefits $ben) {
                    return $ben->mbank->nama_bank;
                })
                ->editColumn('gapok', function (Benefits $ben) {
                    return $ben->gaji_pokok;
                })
                ->editColumn('tunjangan', function (Benefits $ben) {
                    return $ben->gaji_tunjangan;
                })
                ->editColumn('is_active', function (Benefits $ben) {
                    return $ben->is_active;
                })
                ->addColumn('action', function (Benefits $ben) {
                    return "
                    <a href=". route('benefit.edit', $ben) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.benefit.benefit')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('users', $users)
        ->with('depart', $depart)
        ->with('payment', $payment)
        ->with('bank', $bank)
        ->with('edit', $edit)
        ->with('ben', $ben);

    }

    // public function create(Request $request){
    //     $request->validate([
            // 'fk_pegawai' => 'required',
            // 'fk_status_payment' => 'required',
            // 'fk_kelompok_costing' => 'required',
            // 'fk_bank' => 'required',
            // 'gaji_pokok' => 'required',
            // 'gaji_tunjangan' => 'required',
            // 'nomor_rekening' => 'required',
            // 'nomor_npwp' => 'required',
            // 'jumlah_anak' => 'required',
            // 'status_pernikahan' => 'required',
            // 'bpjs' => 'required',
            // 'bpjs_opsi' => 'required',
            // 'bpjs_stat' => 'required',
            // 'bpjs_date' => 'required',
            // 'jamsostek' => 'required',
            // 'jamsostek_opsi' => 'required',
            // 'jamsostek_stat' => 'required',
            // 'jamsostek_date' => 'required',
            // 'pph' => 'required',
            // 'pph_status' => 'required',
            // 'is_active' => 'required',
    //     ]);

    //     try{
    //         Benefits::create([
    //             'fk_pegawai' => request('fk_pegawai'),
    //             'fk_status_payment' => request('fk_status_payment'),
    //             'fk_kelompok_costing' => request('fk_kelompok_costing'),
    //             'fk_bank' => request('fk_bank'),
    //             'gaji_pokok' => request('gaji_pokok'),
    //             'gaji_tunjangan' => request('gaji_tunjangan'),
    //             'nomor_rekening' => request('nomor_rekening'),
    //             'nomor_npwp' => request('nomor_npwp'),
    //             'jumlah_anak' => request('jumlah_anak'),
    //             'status_pernikahan' => request('status_pernikahan'),
    //             'bpjs' => request('bpjs'),
    //             'bpjs_opsi' => request('bpjs_opsi'),
    //             'bpjs_stat' => request('bpjs_stat'),
    //             'bpjs_date' => request('bpjs_date'),
    //             'jamsostek' => request('jamsostek'),
    //             'jamsostek_opsi' => request('jamsostek_opsi'),
    //             'jamsostek_stat' => request('jamsostek_stat'),
    //             'jamsostek_date' => request('jamsostek_date'),
    //             'pph' => request('pph'),
    //             'pph_status' => request('pph_status'),
    //             'is_active' => request('is_active'),
    //         ]);

    //         return back()->with('success', 'Benefits Created Succesfull');
    //     }catch (Throwable $e) {
    //         dd($e);

    //         return back()->with('warning', 'Benefits already exist');
    //     }
    // }

    public function edit(Benefits $ben){

        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $ben = Benefits::where('employee_benefits.id', $ben->id)
                        ->first();
        $emp = Employee::where('employees.user_id', $ben->fk_pegawai)
                        ->join('users', 'users.id', '=', 'employees.user_id')
                        ->first();

        $depart = Department::all()->where('is_active',1);
        $payment = PayrollMethod::all();
        $kelompok = GroupPm::all();
        $bank = Bank::all();
        $edit = 1;

        // dd($emp);

        return view('layouts.backend.pages.hrd.employee.benefit.edit-benefit', [
            'ben' => $ben,
            'kelompok' => $kelompok,
            'emp' => $emp,
            'depart' => $depart,
            'payment' => $payment,
            'bank' => $bank,
            'edit' => $edit,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){

        $validate = request()->validate([
            'fk_bank' => 'required',
            'nomor_rekening' => 'required',
            'nomor_npwp' => 'required',
            'npwp_status' => 'required',
            'status_pernikahan' => 'required',
            'bpjs' => 'required',
            'bpjs_opsi' => 'required',
            'bpjs_stat' => 'required',
            'bpjs_date' => 'required',
            'jamsostek' => 'required',
            'jamsostek_opsi' => 'required',
            'jamsostek_stat' => 'required',
            'pph' => 'required',
            'pph_status' => 'required',
            'fk_kelompok_costing' => 'required',
            'uang_makan' => 'required',
            'uang_transport' => 'required',
            'uang_asuransi' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('benefit.index')->with('danger', 'Benefits Exist');
        }else{
            // dd($request->fk_kelompok_costing);
            $date_bpjs = Carbon::parse($request->bpjs_date)->format('Y-m-d');
            $date_now =  Carbon::parse()->format('Y-m-d');
            $date_askes = Carbon::parse($request->jamsostek_date)->format('Y-m-d');

            $ben = Benefits::find($request->id);
            if($request->gaji_pokok != 0){
                $ben->gaji_pokok = $request->gaji_pokok;
                $ben->gaji_tunjangan = $request->gaji_tunjangan;
                $ben->fk_status_payment = $request->fk_status_payment;
            }

            $ben->fk_status_payment = $request->fk_status_payment;
            $ben->fk_kelompok_costing = $request->fk_kelompok_costing;
            $ben->fk_bank = $request->fk_bank;
            $ben->nomor_rekening = $request->nomor_rekening;
            $ben->nomor_npwp = $request->nomor_npwp;
            $ben->npwp_status = $request->npwp_status;
            $ben->jumlah_anak = $request->jumlah_anak;
            $ben->bpjs = $request->bpjs;
            $ben->bpjs_opsi = $request->bpjs_opsi;
            $ben->bpjs_stat = $request->bpjs_stat;
            $ben->bpjs_date = $date_bpjs;
            $ben->jamsostek = $request->jamsostek;
            $ben->jamsostek_opsi = $request->jamsostek_opsi;
            $ben->jamsostek_stat = $request->jamsostek_stat;
            $ben->jamsostek_date = ($date_askes == $date_now ? NULL : $date_askes );
            $ben->pph = $request->pph;
            $ben->pph_status = $request->pph_status;
            $ben->tabungan_koperasi = $request->tabungan_koperasi;
            $ben->tabungan_kop_state = $request->tabungan_kop_state;
            $ben->uang_makan = $request->uang_makan;
            $ben->uang_transport = $request->uang_transport;
            $ben->uang_asuransi = $request->uang_asuransi;
            $ben->save();

            return redirect()->route('benefit.index')->with('success', 'Benefits data '.$request->nama_department.' has been updated');
        }

    }

    public function fileImportExport()
    {
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $logs = Benefits::get();

        return view('layouts.backend.pages.hrd.employee.benefit.benefit-upload')
        ->with('logs', $logs)
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept);
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function fileImportAuto(Request $request)
    {
        $validatedData = $request->validate([
            'payroll-auto' => 'required',
        ]);
        
        Excel::import(new SallaryImportAuto, $request->file('payroll-auto'));


        if($validatedData){
            return back()->with('success', 'The file has been excel/csv imported to Benefits');
        }else{
            return back()->with('warning', 'The file excel/csv cant be imported to Benefits');
        }
    }

    public function fileImport(Request $request)
    {
        $validatedData = $request->validate([
            'payroll' => 'required',
        ]);
        
        Excel::import(new SallaryImport, $request->file('payroll'));


        if($validatedData){
            return back()->with('success', 'The file has been excel/csv imported to Benefits');
        }else{
            return back()->with('warning', 'The file excel/csv cant be imported to Benefits');
        }
    }

    public function fileImportHr(Request $request)
    {
        $validatedData = $request->validate([
            'hr' => 'required',
        ]);    

        Excel::import(new SallaryImportHr, $request->file('hr'));


        if($validatedData){
            return back()->with('success', 'The file has been excel/csv imported to Benefits');
        }else{
            return back()->with('warning', 'The file excel/csv cant be imported to Benefits');
        }
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function fileExport($slug)
    {
        $date = date("d-m-Y");
        // dd($date);
        return Excel::download(new SallaryExport, 'format-payroll-manual'.$date.'.'.$slug);
    }

    public function fileExportAuto($slug)
    {
        $date = date("d-m-Y");
        // dd($date);
        return Excel::download(new SallaryExportAuto, 'format-payroll-auto'.$date.'.'.$slug);
    }


    public function fileExportHr($slug)
    {
        $date = date("d-m-Y");
        // dd($date);
        return Excel::download(new SallaryExportHr, 'format-hr-'.$date.'.'.$slug);
    }
}
