<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\GroupPm;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class DivisionController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $div = new Division();
        $group_pm = GroupPm::all();
        $depart = Department::all()->where('is_active',1);
        $data_table = Division::all();

        if($request->input('active')==null){
            $data_table = $data_table->whereNotNull('is_active');
        }else{
            $data_table = $data_table->where('is_active', $request->active);
        }

        if ($request->ajax())
        {

            return DataTables::of($data_table)
                ->addIndexColumn()
                ->editColumn('nama_department', function (Division $div) {
                    return $div->departement->nama_department;
                })
                ->editColumn('nama_divisions', function (Division $div) {
                    return $div->nama_divisions;
                })
                ->editColumn('cost_center_code', function (Division $div) {
                    return $div->cost_center_code;
                })
                ->editColumn('group_pm', function (Division $div) {
                    return $div->groupm->name_group;
                })
                ->editColumn('is_active', function (Division $div) {
                    return $div->is_active;
                })
                ->addColumn('action', function (Division $div) {
                    return "
                    <a href=". route('division.edit', $div->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.department.division.division')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('depart', $depart)
        ->with('div', $div)
        ->with('data_table', $data_table)
        ->with('group_pm', $group_pm);

    }

    public function create(Request $request){
        $request->validate([
            'nama_divisions' => 'required',
            'department_id' => 'required',
            'is_active' => 'required',
            'cost_center_code'  => 'required',
            'group_pm'  => 'required',
        ]);

        try{
            Division::create([
                'nama_divisions' => request('nama_divisions'),
                'department_id'  => request('department_id'),
                'is_active' => request('is_active'),
                'group_pm' => request('group_pm'),
                'cost_center_code'  => request('cost_center_code'),
                'created_by' => auth()->user()->name,
            ]);

            return back()->with('success', 'Divisions Created Succesfull');
        }catch (Throwable $e) {
            report($e);

            return back()->with('warning', 'Divisions already exist');
        }
    }

    public function edit(Division $div){

        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $group_pm = GroupPm::all();
        $div = Division::where('id', $div->id)->first();
        $depart = Department::all()->where('is_active',1);

        return view('layouts.backend.pages.hrd.department.division.edit-division')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('depart', $depart)
        ->with('div', $div)
        ->with('group_pm', $group_pm);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'nama_divisions' => 'required',
            'department_id' => 'required',
            'is_active' => 'required',
            'cost_center_code'  => 'required',
            'group_pm'  => 'required',
        ]);

        if(!$validate){
            return redirect()->route('division.index')->with('danger', 'Division Exist');
        }else{
            $div = Division::find($request->id);
            $div->nama_divisions = $request->nama_divisions;
            $div->department_id = $request->department_id;
            $div->cost_center_code = $request->cost_center_code;
            $div->is_active = $request->is_active;
            $div->group_pm = $request->group_pm;
            $div->save();

            return redirect()->route('division.index')->with('success', 'Divisi data '.$request->nama_divisions.' has been updated');
        }
    }
}
