<?php

namespace App\Http\Controllers\Api\v1;

use App\Helper\responapi\responapi;
use App\Http\Controllers\Controller;
use App\Models\TokenUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Cookie;
use Laravel\Passport\Passport;

class AuthController extends Controller
{
    public function register(Request $request) {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|confirmed'
        ]);

        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => bcrypt($fields['password'])
        ]);

        $token = $user->createToken('myapptoken')->plainTextToken;

        $response = [
            'user' => $user,
            'token' => $token
        ];

        return response($response, 201);
    }

    public function login(Request $request) {
        try {
            $validated = $request->validate([
                'email' => 'email|required',
                'password' => 'required',
                'is_active' => 'required',
            ]);

            $user = User::select('employees.id', 
                                'employees.fingerprint_id', 
                                'users.name',
                                'users.email', 
                                'users.password',
                                'users.path', 
                                'users.real_path',
                                'departments.nama_department')
                        ->leftJoin('employees', 'employees.user_id', '=', 'users.id')
                        ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                        ->where('users.email', $request->email)->first();
            if ( ! Hash::check($request->password, $user->password, [])) {
                throw new \Exception('Invalid Credentials');
            }

            $Token = TokenUsers::where('tokenable_id', $user->id)->first();
    
            if(!empty($Token)){
                TokenUsers::where('tokenable_id', $user->id)->delete();
                $tokenResult = $user->createToken('web-token')->plainTextToken;
                return responapi::success([
                    'access_token' => $tokenResult,
                    'token_type' => 'Bearer',
                    'user' => $user
                ],'Authenticated', 200);
            }else{
                $tokenResult = $user->createToken('web-token')->plainTextToken;
                return responapi::success([
                    'access_token' => $tokenResult,
                    'token_type' => 'Bearer',
                    'user' => $user
                ],'Authenticated', 200);
            }
        
            
        } catch (Exception $error) {
            return responapi::error([
                'message' => 'Something went wrong',
                'error' => $error->getMessage(),
            ],'Authentication Failed', 401);
        }
    }

    public function logout(Request $request) {
        try{
            $token = $request->bearerToken();
            $variable = substr($token, 0, strpos($token, "|"));
            
            $deletetokens = TokenUsers::where('id', $variable)->firstorfail()->delete();
            $delete_cookie = Cookie::forget(Passport::cookie());

            $request->user()->currentAccessToken()->delete();
            
            return responapi::success([
                'message' => 'Token Revoked',
                'user' => $token,
            ],'Token Revoked', 200);
        } catch (Exception $error) {
            return responapi::error([
                'message' => 'Token Already Revoked',
                'error' => $error->getMessage(),
            ],'Token Revoked', 401);
        }
    }
}
