<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\UserSetting;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laracasts\Utilities\JavaScript\JavaScriptFacade;
use Laravel\Socialite\Facades\Socialite;

class GoogleSocialiteController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function handleCallback(Request $request)
    {
        try {

            $user = Socialite::driver('google')->user();

            $finduser = User::where('social_id', $user->id)
                            ->where('is_active', 1)
                            ->first();

            if($finduser){

                Auth::login($finduser);
                return redirect('/dashboard')
                ->with('success','Welcome ' .$user->name.'');

            }else{

                $find_mail = User::where('email', $user->email)
                            ->where('is_active', 0)
                            ->first();

                if($find_mail){

                    $update  = User::where('email', $user->email)
                                    ->first();
                    $update->social_id = $user->id;
                    $update->social_type = 'google';
                    $update->save();


                    Session::flush();
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return redirect('/')
                    ->with('success','Your Google Has Snyc, Please Contact HRD to activate your account');

                }else{

                    $user = User::create([
                        'name' => $user->name,
                        'email' => $user->email,
                        'social_id'=> $user->id,
                        'social_type'=> 'google',
                        'password' => bcrypt('12345678google')
                    ]);

                    UserSetting::create([
                        'user_id' => $user->id,
                    ]);

                    Session::flush();
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return redirect('/')
                    ->with('success','Your Account Has Been Created');
                }
            }

        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }
}
