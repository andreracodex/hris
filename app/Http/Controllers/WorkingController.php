<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\KalenderKerja;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx\Rels;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class WorkingController extends Controller
{
    public function index(){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $datas = new KalenderKerja();

        return view('layouts.backend.pages.hrd.employee.schedule.working-calendar')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('datas', $datas)
        ;
    }

    public function showyear(Request $request){
        if($request->ajax())
        {
            $datas = KalenderKerja::where('all_day', 1)->get()->toJson();
            if($request->ajax() == true){
                return $datas;
            }
        }
    }


    public function showschedule(Request $request){
        if($request->ajax())
        {
            $datas = KalenderKerja::where('all_day', 2)
                ->where(function ($q) {
                    $q->where('user_id', Auth::user());
                })->get()->toJson();
            
            $datas2 = KalenderKerja::where('status', 0)
                    ->get()->toJson();
        
            if($request->ajax() == true){
                $profile = pegawai_detail();
                if($profile->fk_jadwal == 1){
                    return $datas2;
                }else{
                    return $datas;
                }
                
            }
        }
    }

    public function cr(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $working = new KalenderKerja();
        $date_cal = NULL;

        return view('layouts.backend.pages.hrd.employee.schedule.create-working-calendar')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('working', $working)
        ->with('date_cal', $date_cal)
        ;
    }

    public function create(Request $request){
        $request->validate([
            'head' => 'required',
            'status' => 'required',
            'kalender_date' => 'required',
            'keterangan'  => 'required',
        ]);

        $date = Carbon::createFromFormat('m/d/Y', $request->kalender_date)->format('Y-m-d H:s:i');

        try{
            KalenderKerja::create([
                'head' => request('head'),
                'status'  => request('status'),
                'kalender_date' => $date,
                'keterangan'  => request('keterangan'),
            ]);

            return back()->with('success', 'Calender Inserted');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Calender already exist');
        }
    }
    public function ajax(Request $request)
    {
        switch ($request->type) {
        case 'add':
            $event = KalenderKerja::create([
            'title' => $request->title,
            'start' => $request->start,
            'end' => $request->end,
        ]);

        return response()->json($event);
        break;

        case 'update':
            $event = KalenderKerja::find($request->id)->update([
            'title' => $request->title,
            'start' => $request->start,
            'end' => $request->end,
        ]);

        return response()->json($event);
        break;

        case 'delete':
            $event = KalenderKerja::find($request->id)->delete();

        return response()->json($event);
        break;
        }
    }
    public function calender(Request $request){
        $recruitemnt = KalenderKerja::where('all_day', 1)->get();
        // ->where('is_active', 1);
        if ($request->ajax())
        {
            return DataTables::of($recruitemnt)
                ->addIndexColumn()
                ->editColumn('head', function (KalenderKerja $kalender) {
                    return $kalender->head;
                })
                ->editColumn('status', function (KalenderKerja $kalender) {
                    return $kalender->status;
                })
                ->editColumn('kalender_date', function (KalenderKerja $kalender) {
                    $cale =  Carbon::parse($kalender->kalender_date)->format('d/M/Y');
                    return $cale;
                })
                ->addColumn('action', function (KalenderKerja $kalender) {
                    return "
                        <a href=". route('working.edit', $kalender->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                    ";
                })
                ->make(true);
        }
    }

    public function edit(KalenderKerja $working){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $kalender = KalenderKerja::where('id', $working->id)->first();
        $date_cal = Carbon::parse($kalender->kalender_date)->format('m/d/Y');


        return view('layouts.backend.pages.hrd.employee.schedule.edit-working-calendar', [
            'working' => $kalender,
            'date_cal' => $date_cal,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'head' => 'required',
            'keterangan' => 'required',
            'kalender_date' => 'required',
            'status' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('working.index')->with('danger', 'Working Calendar Exist');
        }else{
            $kalender_date = Carbon::parse($request->kalender_date)->format('Y-m-d');

            $dep = KalenderKerja::find($request->id);
            $dep->head = $request->head;
            $dep->keterangan = $request->keterangan;
            $dep->kalender_date = $kalender_date;
            $dep->status = $request->status;
            $dep->save();

            return redirect()->route('working.index')->with('success', 'Working data '.$kalender_date.' has been updated');
        }
    }

    // Employee Calender
    public function empindex(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $working = new KalenderKerja();
        $employee = Employee::where('is_active', 1)
                            // ->where('fk_department_id', $dept->fk_department_id)
                            ->get();
        $empsch = KalenderKerja::where('all_day', 2)->get();
        $date_cal = NULL;

        if ($request->ajax())
        {
            return DataTables::of($empsch)
                ->editColumn('id', function (KalenderKerja $kalender) {
                    return $kalender->id;
                })
                ->editColumn('head', function (KalenderKerja $kalender) {
                    return $kalender->head;
                })
                ->editColumn('status', function (KalenderKerja $kalender) {
                    return $kalender->status;
                })
                ->editColumn('kalender_date', function (KalenderKerja $kalender) {
                    $cale =  Carbon::parse($kalender->kalender_date)->format('d/M/Y');
                    return $cale;
                })
                ->addColumn('action', function (KalenderKerja $kalender) {
                    return "
                        <a href=". route('working.empschedit', $kalender->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                        <a href=". route('working.empschdelete', $kalender->id) ." class='example-popover btn btn-xs btn-danger' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Delete Data'><i class='icofont icofont-trash'></i></a>
                    ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.workingemp.index')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('working', $working)
        ->with('date_cal', $date_cal)
        ->with('employee', $employee)
        ;
    }

    public function empschcreate(Request $request){
        
        $request->validate([
            'finger_id' => 'required',
            'status' => 'required',
            'kalender_date' => 'required',
            'keterangan'  => 'required',
        ]);
        $finger = $request->finger_id;
        $date = Carbon::createFromFormat('m/d/Y', $request->kalender_date)->format('Y-m-d H:s:i');
        $emp = Employee::where('fingerprint_id', '=', $finger)->first();
        $head = ''.$emp->username->name.' (Off) '.Carbon::parse($date)->format('d/M/Y').'';
        try{
            KalenderKerja::create([
                'finger_id' => $finger,
                'head' => $head,
                'status'  => request('status'),
                'kalender_date' => $date,
                'keterangan'  => request('keterangan'),
                'all_day' => 2,
            ]);

            return back()->with('success', 'Calender Inserted');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Calender already exist');
        }
    }

    public function empschedit(KalenderKerja $empsch){
        
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $employee = Employee::where('is_active', 1)
        // ->where('fk_department_id', $dept->fk_department_id)
        ->get();

        $kalender = KalenderKerja::where('id', $empsch->id)->first();
        $date_cal = Carbon::parse($kalender->kalender_date)->format('m/d/Y');


        return view('layouts.backend.pages.hrd.employee.workingemp.edit', [
            'working' => $kalender,
            'date_cal' => $date_cal,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'employee' => $employee,
        ]);
    }


    public function empschstore(Request $request){
        $validate = request()->validate([
            'head' => 'required',
            'keterangan' => 'required',
            'kalender_date' => 'required',
            'status' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('working.empindex')->with('danger', 'Working Calendar Exist');
        }else{
            $kalender_date = Carbon::parse($request->kalender_date)->format('Y-m-d');

            $dep = KalenderKerja::find($request->id);
            $dep->head = $request->head;
            $dep->keterangan = $request->keterangan;
            $dep->kalender_date = $kalender_date;
            $dep->status = $request->status;
            $dep->save();

            return redirect()->route('working.empindex')->with('success', 'Working data '.$kalender_date.' has been updated');
        }
    }
    
    public function empschdelete(KalenderKerja $empsch){
        
        if($empsch != null){
            $man = KalenderKerja::find($empsch->id);
            $man->delete();
            return redirect()->route('working.empindex')->with('success', 'Working data has been deleted');
        }else{
            return back()->with('erorr', 'Working data not match');
        }
    }
}
