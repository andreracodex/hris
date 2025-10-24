<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WAController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        return [
            'info' => 'Portal WA PT. Buana Megah',
            'absen' => 'BM<spasi>ABSEN<spasi>NIK',
            'gaji' => 'BM<spasi>GAJI<spasi>NIK',
            'jadwal' => 'BM<spasi>JADWAL<spasi>NIK',
            'contract' => 'BM<spasi>KONTRAK<spasi>NIK',
            'contoh' => 'BM ABSEN 212204',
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
