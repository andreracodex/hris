<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class CategoryTrainingController extends Controller
{

    // Kategory Train
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $train = New TrainingCategory();
        $trains = TrainingCategory::all();

        if ($request->ajax())
        {
            return DataTables::of($trains)
                ->addIndexColumn()
                ->editColumn('training_code', function (TrainingCategory $cat) {
                    return $cat->training_code;
                })
                ->editColumn('name', function (TrainingCategory $cat) {
                    return $cat->name;
                })
                ->editColumn('is_active', function (TrainingCategory $cat) {
                    return $cat->is_active;
                })
                ->addColumn('action', function (TrainingCategory $cat) {
                    return "
                    <a href=". route('cat.edit', $cat->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.training.category.category')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('train', $train);
    }

    public function create(Request $request){
        $request->validate([
            'name' => 'required',
            'training_code' => 'required',
            'is_active' => 'required',
        ]);

        try{
            TrainingCategory::create([
                'name'  => request('name'),
                'training_code'  => request('training_code'),
                'is_active' => request('is_active'),
            ]);

            return back()->with('success', 'Training Category Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Training Category already exist');
        }
    }

    public function edit(TrainingCategory $cat){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();


        $train = TrainingCategory::where('id', $cat->id)->first();
        $cat_train = TrainingCategory::all();

        return view('layouts.backend.pages.hrd.training.category.edit-category', [
            'train' => $train,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'cat_train' => $cat_train,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'name' => 'required',
            'training_code' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('cat.index')->with('danger', 'Training Exist');
        }else{
            $train = TrainingCategory::find($request->id);
            $train->name = $request->name;
            $train->training_code = $request->training_code;
            $train->is_active = $request->is_active;
            $train->save();

            return redirect()->route('cat.index')->with('success', 'Training data '.$request->nama_training.' has been updated');
        }
    }
}
