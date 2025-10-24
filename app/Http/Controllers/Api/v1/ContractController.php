<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContractResource;
use App\Models\Contract;
use App\Models\Employee;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return [
            "info" => "Format Habis Kontrak : BM<spasi>KONTRAK<spasi>NIK",
        ];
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $isi = ContractResource::collection(
            Contract::leftJoin('employees', 'employees.user_id', '=', 'contracts.employee_id')
                    ->leftJoin('users', 'users.id', '=', 'employees.user_id')
                    ->where('status_kontrak', 1)
                    ->where('employees.nik', '=', $id)
                    ->get()
        );

        $chek = Employee::where('nik', $id)->first();
        if($chek != null){
            return $isi;
        }else{
            return responapi::error([
                'message' => 'Contract Belum Ada',
            ],'Bad Request', 401);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
