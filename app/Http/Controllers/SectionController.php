<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Section;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class SectionController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $sec = new Section();
        $div = Division::all()->where('is_active', 1);
        $data_table = Section::all();

        if($request->input('active')==null){
            $data_table = $data_table->whereNotNull('is_active');
        }else{
            $data_table = $data_table->where('is_active', $request->active);
        }

        if ($request->ajax())
        {
            return DataTables::of($data_table)
                ->addIndexColumn()
                ->editColumn('nama_divisions', function (Section $sec) {
                    return $sec->divisi->nama_divisions;
                })
                ->editColumn('nama_sections', function (Section $sec) {
                    return $sec->nama_sections;
                })
                ->editColumn('is_active', function (Section $sec) {
                    return $sec->is_active;
                })
                ->addColumn('action', function (Section $sec) {
                    return "
                    <a href=". route('section.edit', $sec->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.department.section.section')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('div', $div)
        ->with('sec', $sec)
        ->with('data_table', $data_table);
    }

    public function create(Request $request){
        $request->validate([
            'nama_sections' => 'required',
            'division_id' => 'required',
            'is_active' => 'required',
        ]);

        try{
            Section::create([
                'nama_sections' => request('nama_sections'),
                'division_id'  => request('division_id'),
                'is_active' => request('is_active'),
                'created_by' => auth()->user()->name,
            ]);

            return back()->with('success', 'Sections Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Section already exist');
        }
    }

    public function edit(Section $sec){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $div = Division::all();
        $sec = Section::where('id', $sec->id)->first();

        return view('layouts.backend.pages.hrd.department.section.edit-section', [
            'sec' => $sec,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'div' => $div,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'nama_sections' => 'required',
            'division_id' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('section.index')->with('danger', 'Section Exist');
        }else{
            $div = Section::find($request->id);
            $div->nama_sections = $request->nama_sections;
            $div->division_id = $request->division_id;
            $div->is_active = $request->is_active;
            $div->save();

            return redirect()->route('section.index')->with('success', 'Section data '.$request->nama_sections.' has been updated');
        }
    }
}
