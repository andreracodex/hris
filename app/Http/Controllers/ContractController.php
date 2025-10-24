<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\KalenderKerja;
use App\Models\LogAbsensiPegawai;
use App\Models\Setting;
use App\Models\UserSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class ContractController extends Controller
{
 // Contract
    public function index(Request $request, Employee $contract){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $control = Contract::where('employee_id', $contract->user_id)->orderBy('created_at','DESC')->get();
        $control2 = Contract::where('employee_id', $contract->user_id)->latest()->first();
        $old_nik = Contract::where('employee_id', $contract->user_id)
                            ->where('status_kontrak', 1)
                            ->first();

        $old_date = ($control2==null ? null : Carbon::parse($control2->end_contract)->format('d/m/Y'));
        $date_start = ($control2=null ? null : null);
        $date_end = ($control2=null ? null : null);
        $cnt = new Contract();

        if ($request->ajax()) {
        return DataTables::of($control)
            ->addIndexColumn()
            ->editColumn('start', function (Contract $cont) {
                return Carbon::parse($cont->start_contract)->format('d/M/Y');
            })
            ->editColumn('end', function (Contract $cont) {
                return Carbon::parse($cont->end_contract)->format('d/M/Y');
            })
            ->editColumn('dates', function (Contract $cont) {
                $end_month = Carbon::parse($cont->end_contract);
                $start_month = Carbon::parse($cont->start_contract);
                $diff = $start_month->diffInMonths($end_month);  // returns 1
                return $diff+1;
            })
            ->editColumn('old_nik', function (Contract $cont) {
                return $cont->old_nik;
            })
            ->editColumn('status', function (Contract $cont) {
                return $cont->status_kontrak;
            })
            ->editColumn('keterangan', function (Contract $cont) {
                return $cont->keterangan;
            })
            ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.kontrak.contract')
            ->with('data', $data)
            ->with('profile', $profile)
            ->with('dept', $dept)
            ->with('cnt', $cnt)
            ->with('nik', $old_nik)
            ->with('old_contract', $old_date)
            ->with('date_start', $date_start)
            ->with('date_end', $date_end)
            ->with('contract', $contract);

    }

    public function create(Request $request){

        $request->validate([
            'start_contract' => 'required',
            'end_contract' => 'required',
            'status_kontrak' => 'required',
            'nik' => 'required|min:6|max:8',
            'fingerprint_id' => 'required',
            // |unique:employees,
        ]);

        try{
            $start_contract = Carbon::parse($request->start_contract)->format('Y-m-d');
            $end_contract = Carbon::parse($request->end_contract)->format('Y-m-d');
            $check = Contract::where('employee_id', $request->id)->first();

            if($check!=null){
                Contract::where('employee_id', $request->id)
                ->latest()->first()
                ->update([
                    'status_kontrak' => 0,
                    'old_nik' => $request->old_nik,
                    'old_finger' => $request->old_finger
                ]);

                Employee::where('id', $request->id)
                ->update([
                    'nik' => $request->nik,
                    'fingerprint_id' => $request->fingerprint_id
                ]);

                JadwalShift::where('fk_finger', '=', $request->old_finger)
                ->update([
                    'fk_finger' => $request->fingerprint_id
                ]);

                LogAbsensiPegawai::where('fingerprint_id', '=', $request->old_finger)
                ->update([
                    'fingerprint_id' => $request->fingerprint_id
                ]);

                KalenderKerja::where('finger_id', '=', $request->old_finger)
                ->update([
                    'finger_id' => $request->fingerprint_id
                ]);

                Contract::create([
                    'employee_id' => request('id'),
                    'start_contract' => $start_contract,
                    'end_contract' => $end_contract,
                    'old_nik' => request('nik'),
                    'old_finger' => request('fingerprint_id'),
                    'keterangan' => request('keterangan'),
                    'status_kontrak' => request('status_kontrak'),
                ]);

                return redirect('employee')->with('success', 'Contract Created Succesfull');
            }else{

                Employee::where('id', $request->id)
                ->update([
                    'nik' => $request->nik,
                    'fingerprint_id' => $request->fingerprint_id
                ]);

                JadwalShift::where('fk_finger', '=', $request->old_finger)
                ->update([
                    'fk_finger' => $request->fingerprint_id
                ]);

                LogAbsensiPegawai::where('fingerprint_id', '=', $request->old_finger)
                ->update([
                    'fingerprint_id' => $request->fingerprint_id
                ]);

                KalenderKerja::where('finger_id', '=', $request->old_finger)
                ->update([
                    'finger_id' => $request->fingerprint_id
                ]);

                Contract::create([
                    'employee_id' => request('id'),
                    'start_contract' => $start_contract,
                    'end_contract' => $end_contract,
                    'old_nik' => request('nik'),
                    'old_finger' => request('fingerprint_id'),
                    'keterangan' => request('keterangan'),
                    'status_kontrak' => 1,
                ]);
                return redirect('employee')->with('success', 'Contract Created Succesfull');
            }
        }catch (Throwable $e) {
            dd($e);

            return back()->with('warning', 'Contract already exist');
        }
    }

    public function all(Request $request, Employee $contract){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $control = Contract::all();

        if ($request->ajax()) {
            return DataTables::of($control)
                ->addIndexColumn()
                ->editColumn('start', function (Contract $cont) {
                    return Carbon::parse($cont->start_contract)->format('d/M/Y');
                })
                ->editColumn('end', function (Contract $cont) {
                    return Carbon::parse($cont->end_contract)->format('d/M/Y');
                })
                ->editColumn('dates', function (Contract $cont) {
                    $end_month = Carbon::parse($cont->end_contract);
                    $start_month = Carbon::parse($cont->start_contract);
                    $diff = $start_month->diffInMonths($end_month);  // returns 1
                    return $diff+1;
                })
                ->editColumn('old_nik', function (Contract $cont) {
                    return $cont->old_nik;
                })
                ->editColumn('status', function (Contract $cont) {
                    return $cont->status_kontrak;
                })
                ->editColumn('keterangan', function (Contract $cont) {
                    return $cont->keterangan;
                })
                ->addColumn('action', function (Contract $cont) {
                    if($cont->status_kontrak == 1){
                        return "
                        <a href=". route('contract.edit', $cont->id) ." class='btn btn-warning btn-xs' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>&nbsp;";
                    }else{

                    }
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.kontrak.contractall')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('contract', $contract);
    }

    public function edit($id){
        dd($id);
    }
}
