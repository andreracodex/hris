<?php

namespace App\Http\Controllers\Permissions;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Throwable;

class RoleController extends Controller
{
    public function index(){
        $user = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $roles = Role::get();
        $role = new Role;
        $data = Setting::all();

        return view('layouts.backend.pages.setting.role.roles', compact('roles', 'role', 'data', 'profile', 'dept'));
    }

    public function create(Request $request){
        $request->validate([
            'name' => 'required'
        ]);

        try{
            Role::create([
                'name'=> request('name'),
                'guard_name'=> request('guard_name') ?? 'web',
            ]);

            return back()->with('success', 'Role Created Succesfull');
        }catch (Throwable $e) {
            report($e);

            return back()->with('warning', 'Role already exist');
        }
    }

    public function edit(Role $role){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        return view('layouts.backend.pages.setting.role.edit-roles', [
            'role' => $role,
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
            return redirect()->route('roles.index')->with('danger', 'Role Exist');
        }else{
            $flight = Role::find($request->id);
            $flight->name = $request->name;
            $flight->guard_name = $request->guard_name;
            $flight->save();

            return redirect()->route('roles.index');
        }



    }

    public function destroy(Role $role){

        $result = Role::where('id', $role->id)
                ->delete();
        if($result){
            return redirect()->route('roles.index')->with('success', 'The Role has been deleted');
        }else{
            return redirect()->route('roles.index')->with('warning', 'The Role cant deleted');
        }

    }
}
