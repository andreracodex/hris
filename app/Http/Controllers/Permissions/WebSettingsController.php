<?php

namespace App\Http\Controllers\Permissions;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Writer\Ods\Settings;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class WebSettingsController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $settings = new Setting();
        $setting = Setting::get();
        if ($request->ajax())
        {
            return DataTables::of($setting)
                ->addIndexColumn()
                ->editColumn('name', function (Setting $webset) {
                    return $webset->name;
                })
                ->editColumn('value', function (Setting $webset) {
                    return $webset->value;
                })
                ->addColumn('action', function (Setting $webset) {
                    return "<a href=". route('websetting.edit', $webset) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.setting.setweb.settings', compact('data', 'profile', 'dept', 'settings'));
    }

    public function create(Request $request){
        $request->validate([
            'name' => 'required',
            'value' => 'required',
        ]);

        try{
            Setting::create([
                'name' => request('name'),
                'value'  => request('value'),
                'created_by' => 1,
            ]);

            return back()->with('success', 'Web Settings Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Web Settings already exist');
        }
    }

    public function edit(Setting $webset){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $settings = Setting::where('id', $webset->id)->first();

        return view('layouts.backend.pages.setting.setweb.edit-settings', [
            'settings' => $settings,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'name' => 'required',
            'value' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('websetting.index')->with('danger', 'Web Setting Exist');
        }else{
            $webset = Setting::find($request->id);
            $webset->name = $request->name;
            $webset->value = $request->value;
            $webset->save();

            return redirect()->route('websetting.index')->with('success', 'Web Setting data '.$request->name.' has been updated');
        }
    }
}
