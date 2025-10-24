<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\TrainingEmployee;
use App\Models\UserSetting;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class TrainingController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $train = New Training();
        $cat_train = TrainingCategory::all();
        $trains = Training::all();
        $date_start = null;
        $date_end = null;

        if ($request->ajax())
        {
            return DataTables::of($trains)
                ->addIndexColumn()
                ->editColumn('training_cat_id', function (Training $trn) {
                    return $trn->categorytrain->name;
                })
                ->editColumn('training_option', function (Training $trn) {
                    if($trn->training_option === 1){
                        return 'Exsternal';
                    }else if($trn->training_option === 0){
                        return 'Internal';
                    }else{
                        return '-';
                    }
                })
                ->editColumn('nama_training', function (Training $trn) {
                    return $trn->nama_training;
                })
                ->editColumn('nama_trainer', function (Training $trn) {
                    return $trn->nama_trainer;
                })
                ->editColumn('date_start', function (Training $trn) {
                    if($trn->tgl_pelaksanaan == null){
                        return '-';
                    }else{
                        return Carbon::parse($trn->tgl_pelaksanaan)->format('d/M/Y H:i');
                    }

                })
                ->editColumn('date_end', function (Training $trn) {
                    if($trn->tgl_selesai == null){
                        return '-';
                    }else{
                        return Carbon::parse($trn->tgl_selesai)->format('d/M/Y H:i');
                    }
                })
                ->editColumn('is_active', function (Training $trn) {
                    return $trn->is_active;
                })
                ->addColumn('action', function (Training $trn) {
                    return "
                    <a href=". route('training.edit', $trn->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>&nbsp;
                    <a href=". route('employee.trainemp') ." class='example-popover btn btn-xs btn-secondary' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Add Data'><i class='icofont icofont-plus'></i></a>&nbsp;
                    <a href=". route('employee.trainemplview', $trn->id) ." class='example-popover btn btn-xs btn-primary' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='View Train'><i class='icofont icofont-eye'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.training.training.training')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('cat_train', $cat_train)
        ->with('date_start', $date_start)
        ->with('date_end', $date_end)
        ->with('train', $train);

    }

    public function create(Request $request){
        $request->validate([
            'training_cat_id' => 'required',
            'nama_training' => 'required',
            'nama_trainer' => 'required',
            'training_option' => 'required',
            'tgl_pelaksanaan' => 'required',
            'tgl_selesai' => 'required',
            'is_active' => 'required',
        ]);

        try{

            $date_start = Carbon::createFromFormat('d/m/Y H:i:s', $request->tgl_pelaksanaan)->format('Y-m-d H:i:s');
            $date_end = Carbon::createFromFormat('d/m/Y H:i:s', $request->tgl_selesai)->format('Y-m-d H:i:s');

            Training::create([
                'training_cat_id' => request('training_cat_id'),
                'nama_training'  => request('nama_training'),
                'nama_trainer' => request('nama_trainer'),
                'training_option' => request('training_option'),
                'tgl_pelaksanaan' => $date_start,
                'tgl_selesai' => $date_end,
                'created_by' => Auth::user()->name,
                'is_active' => request('is_active'),
            ]);

            return back()->with('success', 'Training Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Training already exist');
        }
    }

    public function edit(Training $train){
        $date_start = ($train->tgl_pelaksanaan == null ? null : $train->tgl_pelaksanaan);
        $date_end = ($train->tgl_selesai == null ? null : $train->tgl_selesai);

        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $train = Training::where('id', $train->id)->first();
        $cat_train = TrainingCategory::all();

        return view('layouts.backend.pages.hrd.training.training.edit-training', [
            'train' => $train,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'cat_train' => $cat_train,
            'date_start' => $date_start,
            'date_end' => $date_end,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'training_cat_id' => 'required',
            'nama_training' => 'required',
            'nama_trainer' => 'required',
            'training_option' => 'required',
            'tgl_pelaksanaan' => 'required',
            'tgl_selesai' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('training.index')->with('danger', 'Training Exist');
        }else{

            $date_start = Carbon::createFromFormat('d/m/Y H:i:s', $request->tgl_pelaksanaan)->format('Y-m-d H:i:s');
            $date_end = Carbon::createFromFormat('d/m/Y H:i:s', $request->tgl_selesai)->format('Y-m-d H:i:s');

            $train = Training::find($request->id);
            $train->training_cat_id = $request->training_cat_id;
            $train->nama_training = $request->nama_training;
            $train->nama_trainer = $request->nama_trainer;
            $train->training_option = $request->training_option;
            $train->tgl_pelaksanaan = $date_start;
            $train->tgl_selesai = $date_end;
            $train->is_active = $request->is_active;
            $train->save();

            $empltrain = TrainingEmployee::all()->where('fk_training', $train->id);
            foreach ($empltrain as $fk_train) {
                    $update = TrainingEmployee::find($fk_train->id);
                    $update->training_start = ($date_start == null ? old($date_start) : $date_start);
                    $update->training_end = ($date_end == null ? old($date_end) : $date_end);
                    $update->status = $train->is_active;
                    $update->save();
            }


            return redirect()->route('training.index')->with('success', 'Training data '.$request->nama_training.' has been updated');
        }
    }


}
