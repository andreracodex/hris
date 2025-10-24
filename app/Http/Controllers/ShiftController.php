<?php

namespace App\Http\Controllers;

use App\Models\JadwalShift;
use App\Models\JadwalShiftEmployee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class ShiftController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $jadwal = new JadwalShiftEmployee();

        $data_table = JadwalShiftEmployee::all();
        if ($request->ajax())
        {
            return DataTables::of($data_table)
                ->addIndexColumn()
                ->editColumn('nama', function (JadwalShiftEmployee $jadwal) {
                    return $jadwal->nama;
                })
                ->editColumn('start_kerja', function (JadwalShiftEmployee $jadwal) {
                    return Carbon::parse($jadwal->start_kerja)->format("H:i:s");
                })
                ->editColumn('end_kerja', function (JadwalShiftEmployee $jadwal) {
                    return Carbon::parse($jadwal->end_kerja)->format("H:i:s");
                })
                ->editColumn('group', function (JadwalShiftEmployee $jadwal) {
                    return $jadwal->group;
                })
                ->editColumn('total', function (JadwalShiftEmployee $jadwal) {
                    return $jadwal->total_jam;
                })
                ->editColumn('is_active', function (JadwalShiftEmployee $jadwal) {
                    return $jadwal->is_active;
                })
                ->addColumn('action', function (JadwalShiftEmployee $jadwal) {
                    return "
                    <a href=". route('shift.edit', $jadwal->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.jadwal.jadwal')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('jadwal', $jadwal);
    }

    public function create(Request $request){
        $request->validate([
            'nama' => 'required',
            'start_kerja' => 'required',
            'end_kerja' => 'required',
            'keterangan' => 'required',
            'jam_kerja' => 'required',
            'total_jam' => 'required',
            'is_active' => 'required',
        ]);

        try{
            JadwalShiftEmployee::create([
                'nama' => request('nama'),
                'start_kerja'  => request('start_kerja'),
                'end_kerja' => request('end_kerja'),
                'keterangan' => request('keterangan'),
                'jam_kerja' => request('jam_kerja'),
                'total_jam' => request('total_jam'),
                'is_active' => request('is_active'),
            ]);

            return back()->with('success', 'Shift Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Shift already exist');
        }
    }

    public function edit(JadwalShiftEmployee $shift){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $jadwal = JadwalShiftEmployee::where('id', $shift->id)->first();

        return view('layouts.backend.pages.hrd.employee.jadwal.jadwal-edit', [
            'jadwal' => $jadwal,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'nama' => 'required',
            'start_kerja' => 'required',
            'end_kerja' => 'required',
            'keterangan' => 'required',
            'jam_kerja' => 'required',
            'total_jam' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('shift.index')->with('danger', 'Jadwal Shift already Exist');
        }else{
            $jadwal = JadwalShiftEmployee::find($request->id);
            $jadwal->nama = $request->nama;
            $jadwal->start_kerja = $request->start_kerja;
            $jadwal->end_kerja = $request->end_kerja;
            $jadwal->keterangan = $request->keterangan;
            $jadwal->jam_kerja = $request->jam_kerja;
            $jadwal->total_jam = $request->total_jam;
            $jadwal->is_active = $request->is_active;
            $jadwal->save();

            return redirect()->route('shift.index')->with('success', 'Jadwal Shift data '.$request->nama.' has been updated');
        }
    }
}
