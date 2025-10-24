<?php

namespace App\Http\Controllers;

use App\Models\CostCenter;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CostCenterController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $cost = new CostCenter();
        $data_table = CostCenter::all();
        if ($request->ajax())
        {
            return DataTables::of($data_table)
                ->addIndexColumn()
                ->editColumn('nama_department', function (CostCenter $cost) {
                    return $cost->depts->nama_department;
                })
                ->editColumn('cost_center_code', function (CostCenter $cost) {
                    $data = setting_web();
                    $result = ($data[41]->value.$cost->cost_center_code);
                    return $result;
                })
                ->editColumn('cost_center_description', function (CostCenter $cost) {
                    return $cost->cost_center_description;
                })
                ->addColumn('action', function (CostCenter $cost) {
                    return "
                    <a href=". route('costcenter.edit', $cost->cost_center_id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.employee.coc.cost', compact('data', 'profile', 'dept','cost'));
    }

    public function create(){

    }

    public function edit(){

    }

    public function store(){

    }
}
