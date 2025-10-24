<?php

namespace App\Http\Controllers\Permissions;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    public function index(Request $request){
        $user = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $permission = Permission::get();
        $permis = new Permission;

        if ($request->ajax())
        {
            return DataTables::of($permission)
                ->addIndexColumn()
                ->addColumn('action', function (Permission $trn) {
                    return "
                    <a href=". route('permission.edit', $trn->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>&nbsp;
                ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.setting.permission.permission', compact('permission','permis','data','profile', 'dept'));
    }

    public function create(Request $request){
        $request->validate([
            'name' => 'required'
        ]);

        try{
            Permission::create([
                'name'=> request('name'),
                'guard_name'=> request('guard_name') ?? 'web',
                'guard_group'=> request('guard_group'),
            ]);

            return back()->with('success', 'Permission Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Permission already exist');
        }
    }

    public function edit(Permission $permis){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        return view('layouts.backend.pages.setting.permission.edit-permissions', [
            'permis' => $permis,
            'submit' => 'Update',
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required',
        ]);

        if(!$validated){
            return redirect()->route('permission.index')->with('danger', 'Role Exist');
        }else{
            $flight = Permission::find($request->id);
            $flight->name = $request->name;
            $flight->guard_name = $request->guard_name;
            $flight->guard_group = $request->guard_group;
            $flight->save();

            return redirect()->route('permission.index');
        }


    }
}
