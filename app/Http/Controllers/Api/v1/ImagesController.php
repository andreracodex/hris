<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Http\Resources\ImagesResource;
use App\Http\Resources\UserDetailsResource;
use App\Models\Employee;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ImagesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except('show');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function show(Employee $image)
    {
        return response()->json([
            'users_detail' => new ImagesResource($image),
        ], 200);
        // try{
        //     return responapi::success([
        //         'message' => 'Load User Detail',
        //         'users_detail' => new ImagesResource($image)], 'Load Users '.$image->nik.'',201);
        // } catch (Exception $error) {
        //     return responapi::error([
        //         'message' => 'Something went wrong',
        //         'error' => $error->getMessage(),
        //     ],'Authentication Failed', 401);
        // }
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
