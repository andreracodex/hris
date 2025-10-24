<?php

namespace App\Http\Controllers\Permissions;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(){
        $user = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $users = User::has('roles')->get();
        $roles = Role::get();
        return view('layouts.backend.pages.setting.user.index', compact('data', 'profile', 'roles', 'users', 'dept'));
    }

    public function create(){
        $user = User::where('email', request('email'))->first();

        if($user){
            $user->assignRole(request('roles'));
            return back()->with('success', 'User Assign Role Succesfull');
        }else{
            return back()->with('warning', 'User Assign Rule Unsuccesfull Check email exist');
        }
    }

    public function edit(User $user){
        $users = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        return view('layouts.backend.pages.setting.user.edit',
        [
            'user' => $user,
            'users' => User::has('roles')->get(),
            'roles' => Role::get(),
            'data' =>  $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);

    }

    public function store(User $user){
        $user->syncRoles(request('roles'));
        return redirect()->route('userrole.index')->with('success','User Assign Role Updated');
    }

    // Access Control Account
    public function accessindex(Request $request){
        $user = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $employee = User::all();
                            // ->where('is_active', 1);
        $emp = new Employee();
        if ($request->ajax())
        {
            return DataTables::of($employee)
                ->addIndexColumn()
                ->editColumn('name', function (User $emp) {
                    return $emp->name.' '.$emp->last_name;
                })
                ->editColumn('email', function (User $emp) {
                    return $emp->email;
                })
                ->editColumn('is_active', function (User $emp) {
                    return $emp->is_active;
                })
                ->addColumn('action', function (User $emp) {
                    return "<a href=". route('useraccess.edit', $emp) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.setting.access.access', compact('data', 'profile', 'user', 'dept', 'employee', 'emp'));
    }

    public function accessedit(Employee $slug){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $emp = Employee::join('users', 'users.id', '=', 'employees.user_id')
                ->where('users.is_active', 1)
                ->where('employees.user_id', $slug->id)
                ->first();

        return view('layouts.backend.pages.setting.access.access-edit', [
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'emp' => $emp,
        ]);
    }

    public function accessstore(Request $request){
        $validate = request()->validate([
            'email' => 'required',
            'is_active' => 'required',
            'user_type' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('useraccess.index')->with('danger', 'UCLA Exist');
        }else{
            $acl = User::find($request->id);
            $acl->email = $request->email;
            $acl->is_active = $request->is_active;
            $acl->user_type = $request->user_type;
            $acl->save();

            return redirect()->route('useraccess.index')->with('success', 'UCLA data '.$request->email.' has been updated');
        }
    }

    public function api_all(User $user){

        return $user;
    }
}
