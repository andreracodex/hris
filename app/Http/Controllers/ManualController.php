<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\ManualPayroll as ModelsManualPayroll;
use App\Models\ManualPayrolls;
use Carbon\Carbon;
use Illuminate\Http\Request;
use ManualPayroll;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class ManualController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $bnk = ManualPayrolls::all();
        $emp = Employee::where('is_active', 1)->get();
        $manual = New ManualPayrolls();
        $date_emp = NULL;

        if($request->ajax())
        {
            return DataTables::of($bnk)
                ->addIndexColumn()
                ->editColumn('employee', function (ManualPayrolls $manual) {
                    return $manual->employee->username->name;
                })
                ->editColumn('type', function (ManualPayrolls $manual) {
                    return $manual->type;
                })
                ->editColumn('keterangan', function (ManualPayrolls $manual) {
                    return $manual->keterangan;
                })
                ->editColumn('value', function (ManualPayrolls $manual) {
                    return rupiah($manual->value);
                })
                ->editColumn('month_periode', function (ManualPayrolls $manual) {
                    if($manual->month_periode != null){
                        $value = Carbon::parse($manual->month_periode)->format('d/M/Y');
                        return $value;
                    }else{
                        return "-";
                    }
                })
                ->editColumn('is_active', function (ManualPayrolls $manual) {
                    return $manual->is_active;
                })
                ->addColumn('action', function (ManualPayrolls $manual) {
                    return "
                    <a href=". route('manual.edit', $manual->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                    <a href=". route('manual.delete', $manual->id) ." class='example-popover btn btn-xs btn-danger' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Delete Data'><i class='icofont icofont-trash'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.manuals.index')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('manual', $manual)
        ->with('emp', $emp)
        ->with('date_emp', $date_emp)
        ;
    }

    public function create(Request $request){
        $request->validate([
            'employee_id' => 'required',
            'type' => 'required',
            'month_periode' => 'required',
            'keterangan' => 'required',
            'value' => 'required',
        ]);

        try{
            
            $date_manual = Carbon::createFromFormat('m/d/Y', $request->month_periode)->format('Y-m-d');
            
            ManualPayrolls::create([
                'employee_id' => request('employee_id'),
                'type'  => request('type'),
                'month_periode' => $date_manual,
                'keterangan' => request('keterangan'),
                'value' => request('value'),
                'is_active' => request('is_active'),
            ]);

            return back()->with('success', 'Manual Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Manual already exist');
        }
    }   

    public function edit(ManualPayrolls $manual){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $emp = Employee::where('is_active', 1)->get();
        
        $date_emp = Carbon::parse($manual->month_periode)->format('m/d/Y');
        $manual = ManualPayrolls::where('id', $manual->id)->first();

        return view('layouts.backend.pages.hrd.employee.manuals.edit', [
            'manual' => $manual,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'emp' => $emp,
            'date_emp' => $date_emp,
        ]);
    }
    

    public function store(Request $request){
        $validate = request()->validate([
            'employee_id' => 'required',
            'type' => 'required',
            'month_periode' => 'required',
            'keterangan' => 'required',
            'value' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('manual.index')->with('danger', 'Manual Exist');
        }else{
            $manual_periode = Carbon::createFromFormat('m/d/Y', $request->month_periode)->format('Y-m-d');

            $dep = ManualPayrolls::find($request->id);
            $dep->employee_id = $request->employee_id;
            $dep->type = $request->type;
            $dep->month_periode = $manual_periode;
            $dep->keterangan = $request->keterangan;
            $dep->value = $request->value;
            $dep->is_active = $request->is_active;
            $dep->save();

            return redirect()->route('manual.index')->with('success', 'Manual data '.$request->month_periode.' has been updated');
        }
    }

    public function destroy(ManualPayrolls $manual){
        if($manual != null){
            $man = ManualPayrolls::find($manual->id);
            $man->delete();
            return redirect()->route('manual.index')->with('success', 'Manual data has been deleted');
        }else{
            return back()->with('erorr', 'Manual data empty');
        }
    }
}
