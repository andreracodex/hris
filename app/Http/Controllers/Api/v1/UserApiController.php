<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Http\Resources\InfoResource;
use App\Http\Resources\UserResource;
use App\Models\TokenUsers;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class UserApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try{
            $users = Auth::user();
            $employee = User::select('employees.fingerprint_id', 
                                        'employees.nik',
                                        'users.name',
                                        'users.last_name',
                                        'users.tempat_lahir',
                                        'users.tanggal_lahir',
                                        'agama.nama as agama',
                                        'users.email', 
                                        'users.path', 
                                        'users.real_path',
                                        'users.alamat_ktp',
                                        'users.alamat_domisili',
                                        'users.nomor_telepon_1',
                                        'users.nomor_telepon_2',
                                        'departments.nama_department',
                                        'divisions.nama_divisions')
                                ->leftJoin('employees', 'employees.user_id', '=', 'users.id')
                                ->leftJoin('agama', 'agama.id', '=', 'users.agama')
                                ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                                ->leftJoin('divisions', 'divisions.id', '=', 'employees.fk_divisi')
                                ->where('employees.is_active', 1)
                                ->where('users.email', $users->email)->first();
            return responapi::success([
                'message' => 'Load Data User Detail',
                'user' =>  [
                    'fingerprint' => $employee->fingerprint_id,
                    'nik' => $employee->nik,
                    'department' => $employee->nama_department,
                    'divisi' => $employee->nama_divisions,
                    'name' => $employee->name.' '.$employee->last_name,
                    'ttl' => $employee->tempat_lahir.', '.Carbon::parse($employee->tanggal_lahir)->format('d F Y'),
                    'agama' => $employee->agama,
                    'email' => $employee->email,
                    'alamat' => $employee->alamat_ktp,
                    'domisili' => $employee->alamat_domisili,
                    'telp' => $employee->nomor_telepon_1,
                    'hp' => $employee->nomor_telepon_2,
                ],
            ], 'Success Load Data', 201);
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
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        //
    }
}
