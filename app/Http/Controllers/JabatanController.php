<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class JabatanController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $jab = New Jabatan();
        $jbt = Jabatan::all()->where('is_active', 1);

        if ($request->ajax())
        {
            return DataTables::of($jbt)
                ->addIndexColumn()
                ->editColumn('nama', function (Jabatan $jabatan) {
                    return $jabatan->nama;
                })
                ->editColumn('keterangan', function (Jabatan $jabatan) {
                    return $jabatan->keterangan;
                })
                ->editColumn('is_active', function (Jabatan $jabatan) {
                    return $jabatan->is_active;
                })
                ->addColumn('action', function (Jabatan $jabatan) {
                    return "
                    <a href=". route('jabatan.edit', $jabatan->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.jabatan.jabatan')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('jab', $jab);

    }

    public function create(Request $request){
        $request->validate([
            'nama' => 'required',
            'keterangan' => 'required',
            'is_active' => 'required',
        ]);

        try{
            Jabatan::create([
                'nama' => request('nama'),
                'keterangan'  => request('keterangan'),
                'is_active' => request('is_active'),
            ]);

            return back()->with('success', 'Jabatan Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Bank already exist');
        }
    }

    public function edit(Jabatan $jab){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $jab = Jabatan::where('id', $jab->id)->first();

        return view('layouts.backend.pages.hrd.employee.jabatan.edit-jabatan', [
            'jab' => $jab,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'nama' => 'required',
            'keterangan' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('jabatan.index')->with('danger', 'Jabatan already Exist');
        }else{
            $jab = Jabatan::find($request->id);
            $jab->nama = $request->nama;
            $jab->keterangan = $request->keterangan;
            $jab->is_active = $request->is_active;
            $jab->save();

            return redirect()->route('jabatan.index')->with('success', 'Jabatan data '.$request->nama.' has been updated');
        }
    }
}
