<?php

namespace App\Http\Controllers;

use App\Models\Accident;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\Training;
use App\Models\UserSetting;
use Carbon\Carbon;
use DeepCopy\DeepCopy;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class AccidentController extends Controller
{
    public function  index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $depart = Department::all()->where('is_active',1);
        $accident = new Accident();
        $date_start = null;
        $time = null;

        $acc = Accident::all();
        if ($request->ajax())
        {
            return DataTables::of($acc)
                ->addIndexColumn()
                ->editColumn('tanggal', function (Accident $accd) {
                    return Carbon::parse($accd->tanggal)->isoFormat('dddd, d/MM/Y');
                })
                ->editColumn('time', function (Accident $accd) {
                    return Carbon::parse($accd->time)->format('H:i');
                })
                ->editColumn('korban', function (Accident $accd) {
                    return $accd->korban;
                })
                ->editColumn('saksi', function (Accident $accd) {
                    return $accd->saksi;
                })
                ->editColumn('jabatan', function (Accident $accd) {
                    return $accd->jabatan;
                })
                ->editColumn('lokasi', function (Accident $accd) {
                    return $accd->lokasi;
                })
                ->editColumn('is_active', function (Accident $accd) {
                    return $accd->is_active;
                })
                ->addColumn('action', function (Accident $accd) {
                    return "
                    <a href=". route('accident.edit', $accd->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.accident.accident')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('accident', $accident)
        ->with('date_start', $date_start)
        ->with('time', $time)
        ->with('department', $depart);
    }

    public function create(Request $request){

        $request->validate([
            'tanggal' => 'required',
            'time' => 'required',
            'korban' => 'required',
            'saksi' => 'required',
            'corrective' => 'required',
            'jabatan' => 'required',
            'umur' => 'required',
            'department_id' => 'required',
            'lokasi' => 'required',
            'kronologi' => 'required',
            'injured' => 'required',
            'placed' => 'required',
            'is_active' => 'required',
        ]);

        try{
            $tanggal = Carbon::parse($request->tanggal)->format('Y-m-d');
            $time = Carbon::parse($request->time)->format('H:i');
            Accident::create([
                'tanggal' => $tanggal,
                'time' => $time,
                'korban' => request('korban'),
                'saksi'  => request('saksi'),
                'corrective' => request('corrective'),
                'jabatan' => request('jabatan'),
                'umur' => request('umur'),
                'department_id' => request('department_id'),
                'lokasi' => request('lokasi'),
                'kronologi' => request('kronologi'),
                'injured' => request('injured'),
                'placed' => request('placed'),
                'is_active' => request('is_active'),
            ]);

            return back()->with('success', 'Accident Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Accident already exist');
        }
    }

    public function edit(Accident $acc){
        $date_start = Carbon::parse($acc->tanggal)->format('m/d/Y');
        $time = Carbon::parse($acc->time)->format('H:i');

        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $depart = Department::all()->where('is_active',1);
        $accident = Accident::where('id', $acc->id)->first();

        return view('layouts.backend.pages.hrd.accident.accident-edit', [
            'accident' => $accident,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'date_start' => $date_start,
            'time' => $time,
            'department' => $depart,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'tanggal' => 'required',
            'time' => 'required',
            'korban' => 'required',
            'saksi' => 'required',
            'corrective' => 'required',
            'jabatan' => 'required',
            'umur' => 'required',
            'department_id' => 'required',
            'lokasi' => 'required',
            'kronologi' => 'required',
            'injured' => 'required',
            'placed' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('accident.index')->with('danger', 'Accident Exist');
        }else{
            $date_start = Carbon::parse($request->tanggal)->format('Y-m-d');
            $date_end = Carbon::parse($request->time)->format('H:i');

            $accident = Accident::find($request->id);
            $accident->tanggal = $date_start;
            $accident->time = $date_end;
            $accident->korban = $request->korban;
            $accident->saksi = $request->saksi;
            $accident->corrective = $request->corrective;
            $accident->jabatan = $request->jabatan;
            $accident->umur = $request->umur;
            $accident->department_id = $request->department_id;
            $accident->lokasi = $request->lokasi;
            $accident->kronologi = $request->kronologi;
            $accident->injured = $request->injured;
            $accident->placed = $request->placed;
            $accident->is_active = $request->is_active;
            $accident->save();

            return redirect()->route('accident.index')->with('success', 'Accident data has been updated');
        }
    }
}
