<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Http\Resources\JadwalDetailResource;
use App\Http\Resources\JadwalResource;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\LogAbsensiPegawai;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try{
            $user = Auth::user();
            $emp = Employee::where('user_id', $user->id)->first();
        
            return responapi::success([
                'message' => 'Load Absen All',
                'jadwal' => JadwalDetailResource::make(JadwalShift::where('fk_finger', $emp->fingerprint_id)->get())
            ], 'Success', 201);
        } catch (Exception $error) {
            return responapi::error([
                'message' => 'Jadwal Absen Empty',
                'error' => $error->getMessage(),
            ],'Authentication Failed', 400);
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
     * @param  \App\Models\JadwalShift  $jadwalshift
     * @return \Illuminate\Http\Response
     */
    public function show(JadwalShift $jadwalshift)
    {
        try{
            return responapi::success([
                'message' => 'Absen -7 Days Loaded',
                'last_absen' => new JadwalResource($jadwalshift)
            ],'Absen -7 Days Loaded', 201);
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
     * @param  \App\Models\LogAbsensiPegawai  $logAbsensiPegawai
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LogAbsensiPegawai $logAbsensiPegawai)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LogAbsensiPegawai  $logAbsensiPegawai
     * @return \Illuminate\Http\Response
     */
    public function destroy(LogAbsensiPegawai $logAbsensiPegawai)
    {
        //
    }
}
