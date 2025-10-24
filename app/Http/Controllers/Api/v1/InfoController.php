<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserDetailsResource;
use App\Http\Resources\UserResource;
use App\Models\Employee;
use Exception;
use Illuminate\Http\Request;

class InfoController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum')->except('index', 'show');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try{
            return responapi::success([
                'message' => 'Employee Data Per 10 Page',
                'emp_data' => Employee::select('employees.fingerprint_id', 
                                                        'employees.nik',
                                                        'users.name',
                                                        'users.tempat_lahir',
                                                        'users.tanggal_lahir',
                                                        'users.email', 
                                                        'users.path', 
                                                        'users.real_path',
                                                        'users.alamat_ktp',
                                                        'users.alamat_domisili',
                                                        'users.nomor_telepon_1',
                                                        'users.nomor_telepon_2',
                                                        'departments.nama_department',
                                                        'divisions.nama_divisions')
                                                ->leftJoin('users', 'users.id', '=', 'employees.user_id')
                                                ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                                                ->leftJoin('divisions', 'divisions.id', '=', 'employees.fk_divisi')
                                                ->where('employees.is_active', 1)->paginate(10)
            ],'Success Load Employee', 201);
        } catch (Exception $error) {
            return responapi::error([
                'message' => 'Something went wrong',
                'error' => $error->getMessage(),
            ],'Authentication Failed', 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //   
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function show(Employee $employee)
    {   
        try{
            return responapi::success([
                'message' => 'Load User Detail',
                'users_detail' => new UserDetailsResource($employee)], 'Load Users '.$employee->nik.'',201);
        } catch (Exception $error) {
            return responapi::error([
                'message' => 'Something went wrong',
                'error' => $error->getMessage(),
            ],'Authentication Failed', 401);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Employee $employee)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function destroy(Employee $employee)
    {
        //
    }
}
