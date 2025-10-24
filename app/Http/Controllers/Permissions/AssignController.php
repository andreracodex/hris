<?php

namespace App\Http\Controllers\Permissions;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Spatie\Permission\Contracts\Role as ContractsRole;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Profiler\Profile;
use Throwable;

class AssignController extends Controller
{
    public function index(){
        $user = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $roles = Role::get();
        $role = new Role;
        $permission = Permission::get();

        return view('layouts.backend.pages.setting.assign.assign', compact('role', 'roles','permission','data','profile', 'dept'));
    }

    public function store(Role $role){

        request()->validate([
            'role' => 'required',
            'permission' => 'array|required',
        ]);

        try{
            $role = Role::find(request('role'));
            $role->givePermissionTo(request('permission'));

            return back()->with('success', 'Assign permission to '."{$role->name}".' Granted');
        }catch (Throwable $e) {
            report($e);

            return back()->with('warning', 'Permission already exist');
        }
    }

    public function edit(Role $role){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        return view('layouts.backend.pages.setting.assign.sync-assign',
        [
            'role'=> $role,
            'roles'=> Role::get(),
            'permission'=> Permission::get(),
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function update(Role $role){
        request()->validate([
            'role' => 'required',
            'permission' => 'array|required',
        ]);

        $role->syncPermissions(request('permission'));

        return redirect()->route('assign.index')->with('success', 'The Permission has been Sync');
    }


}
