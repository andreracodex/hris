<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SettingsFinger;
use Exception;
use Illuminate\Http\Request;
use Mockery\Undefined;
use PhpOffice\PhpSpreadsheet\Reader\Xls\RC4;
use Rats\Zkteco\Lib\Helper\Util;
use Rats\Zkteco\Lib\ZKTeco;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class FingerController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $settings = new SettingsFinger();
        $setting = SettingsFinger::get();
        if ($request->ajax())
        {
            return DataTables::of($setting)
                ->addIndexColumn()
                ->editColumn('ip', function (SettingsFinger $webset) {
                    return $webset->ip;
                })
                ->editColumn('port', function (SettingsFinger $webset) {
                    return $webset->port;
                })
                ->editColumn('terminal_ID', function (SettingsFinger $webset) {
                    return $webset->TerminalID;
                })
                ->editColumn('user_finger', function (SettingsFinger $webset) {
                    return $webset->user_finger;
                })
                ->editColumn('password', function (SettingsFinger $webset) {
                    return $webset->password;
                })
                ->editColumn('keterangan', function (SettingsFinger $webset) {
                    return $webset->keterangan;
                })
                ->addColumn('action', function (SettingsFinger $webset) {
                    return "<a href=". route('finger.edit', $webset) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>&nbsp;
                    <a href=". route('finger.remove', $webset) ." class='example-popover btn btn-xs btn-danger' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='View Finger Data'><i class='icofont icofont-eye'></i></a>";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.setting.setfinger.settingsfinger', compact('data', 'profile', 'dept', 'settings'));
    }

    public function create(Request $request){

        $request->validate([
            'ip' => 'required',
            'port' => 'required',
            'terminal_id' => 'required',
            'keterangan' => 'required',
        ]);

        try{
            SettingsFinger::create([
                'ip' => request('ip'),
                'port'  => request('port'),
                'terminal_id'  => request('terminal_id'),
                'keterangan'  => request('keterangan'),
            ]);

            return back()->with('success', 'Web Settings Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Web Settings already exist');
        }
    }

    public function edit(SettingsFinger $finger){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $settings = SettingsFinger::where('id', $finger->id)->first();

        return view('layouts.backend.pages.setting.setfinger.edit-settings', [
            'settings' => $settings,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'ip' => 'required',
            'port' => 'required',
            'terminal_id' => 'required',
            'keterangan' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('finger.index')->with('danger', 'Web Setting Exist');
        }else{
            $webset = SettingsFinger::find($request->id);
            $webset->ip = $request->ip;
            $webset->port = $request->port;
            $webset->TerminalID = $request->terminal_id;
            $webset->user_finger = ($request->user_finger == null ? null : $request->user_finger);
            $webset->password = ($request->password == null ? null : $request->password);
            $webset->keterangan = $request->keterangan;
            $webset->save();

            return redirect()->route('finger.index')->with('success', 'Web Setting data '.$request->ip.' has been updated');
        }
    }

    public function remove(SettingsFinger $finger){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $settings = new SettingsFinger();
    
        $finger = SettingsFinger::find($finger->id);
        $att = new ZKTeco($finger->ip, $finger->port); // Masuk
        $result = $att->connect();
        $time = $att->getTime();
        $time = $att->getTime();
        $att->disableDevice();
        $attendace = $att->getUser();
        // dd($attendace);
        try{
            if($result){
                return view('layouts.backend.pages.setting.setfinger.remove-user', [
                    'finger' => $finger,
                    'attendace' => $attendace,
                    'settings' => $settings,
                    'data' => $data,
                    'profile' => $profile,
                    'dept' => $dept,
                    'time' => $time,
                ]);
            }
        }catch (Exception $e){
            return redirect()->route('finger.index')
                ->with('settings', $settings)
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept)
                ->with('danger', 'Finger not exist or IP not reach'); 
        }   
    }

    public function removeuser(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        set_time_limit(60);

        $uid = ($request->uid);
        $finger = SettingsFinger::find($request->id);
        $settings = new SettingsFinger();
        $att = new ZKTeco($finger->ip); // Masuk
        $result1 = $att->connect();
        try{
            if($result1){
                $att->disableDevice();
                $att->removeUser($uid);
                $att->testVoice();
                
                $att->enableDevice();
                
                return redirect()->route('finger.index')->with('success', 'Finger data '.$uid.' has been deleted');
            }
        }catch (Exception $e){

            return redirect()->route('finger.index')
                ->with('settings', $settings)
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept)
                ->with('danger', 'Finger not exist or IP not reach'); 
        }   
    }

    public function createuser(Request $request){
        set_time_limit(0);
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $finger_id = ($request->finger);
        $settings = new SettingsFinger();
        $finger = SettingsFinger::find($finger_id);
            
        return view('layouts.backend.pages.setting.setfinger.create')
        ->with('finger', $finger)
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('settings', $settings);
    }

    public function createnew(Request $request){
        
        // dd($request->uid, $request->name, $request->password, $request->cardno, $request->finger);
        set_time_limit(30);
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        request()->validate([
            'uid' => 'required',
            'name' => 'required',
        ]);

        $uid = $request->uid;
        $userid = $request->uid;
        $name = $request->name;
        $password = $request->password;
        $cardno_user = $request->cardno;
        $role = $request->role;

        if($cardno_user == null){
            $cardno = 0;
        }else{
            $cardno = $cardno_user;
        }

        if($password == null){
            $password = null;
        }else{
            $password = $password;
        }

        $settings = new SettingsFinger();
        $finger_id = ($request->finger);
        $finger = SettingsFinger::find($finger_id);
        $att = new ZKTeco($finger->ip); // Masuk
        $result1 = $att->connect();
        $att->disableDevice();
        $attendace = $att->getUser();

        // Function to iteratively search for a given value
        function searchForId($search_value, $array, $id_path) {
        
            // Iterating over main array
            foreach ($array as $key1 => $val1) {
        
                $temp_path = $id_path;
                
                // Adding current key to search path
                array_push($temp_path, $key1);
        
                // Check if this value is an array
                // with atleast one element
                if(is_array($val1) and count($val1)) {
        
                    // Iterating over the nested array
                    foreach ($val1 as $key2 => $val2) {
        
                        if($val2 == $search_value) {
                                
                            // Adding current key to search path
                            array_push($temp_path, $key2);
                                
                            return join(" ", $temp_path);
                        }
                    }
                }
                
                elseif($val1 == $search_value) {
                    return join(" ", $temp_path);
                }
            }
            
            return null;
        }

        if(searchForId($uid, $attendace, array('$')) != null){
            return back()->with('error', 'Already Finger Exist'); 
        }
        try{
            if($result1){
                $att->disableDevice();
                $att->setUser($uid, $userid, $name, $password, $role, $cardno);
                $attendace = $att->getUser();
                $att->enableDevice();
    
                return redirect('finger.index')
                ->with('success', 'Finger not exist or IP not reach'); 
            }else{
                return back()->with('danger', 'Canot Connect Finger not reach'); 
            }
        }catch (Exception $e){
            return back()->with('error', 'Already Finger Exist'); 
        }

    }
}
