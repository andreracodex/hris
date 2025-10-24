<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class DepartmentController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $depts = new Department();
        $data_table = Department::all();


        if($request->input('active')==null){
            $data_table = $data_table->whereNotNull('is_active');
        }else{
            $data_table = $data_table->where('is_active', $request->active);
        }

        if ($request->ajax())
        {

            return DataTables::of($data_table)
                ->addIndexColumn()
                ->editColumn('nama_department', function (Department $depts) {
                    return $depts->nama_department;
                })
                ->editColumn('is_produksi', function (Department $depts) {
                    return $depts->is_produksi;
                })
                ->editColumn('is_active', function (Department $depts) {
                    return $depts->is_active;
                })
                ->addColumn('action', function (Department $depts) {
                    return "
                    <a href=". route('department.edit', $depts->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.department.dept.dept', ['$submit' => 'Create'])
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('depts', $depts)
        ->with('data_table', $data_table)
        ;

    }

    public function create(Request $request){
        $request->validate([
            'nama_department' => 'required',
            'is_produksi' => 'required',
            'is_active' => 'required',
        ]);

        try{
            Department::create([
                'nama_department' => request('nama_department'),
                'is_produksi'  => request('is_produksi'),
                'is_active' => request('is_active'),
                'created_by' => auth()->user()->name,
            ]);

            return back()->with('success', 'Departments Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Departments already exist');
        }
    }

    public function edit(Department $dep){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $depts = Department::where('id', $dep->id)->first();

        return view('layouts.backend.pages.hrd.department.dept.edit-dept', [
            'depts' => $depts,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'nama_department' => 'required',
            'is_produksi' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('department.index')->with('danger', 'Department Exist');
        }else{
            $dep = Department::find($request->id);
            $dep->nama_department = $request->nama_department;
            $dep->is_produksi = $request->is_produksi;
            $dep->is_active = $request->is_active;
            $dep->save();

            return redirect()->route('department.index')->with('success', 'Department data '.$request->nama_department.' has been updated');
        }
    }
}
