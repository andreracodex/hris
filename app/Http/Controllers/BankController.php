<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class BankController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $bank = New Bank();
        $bnk = Bank::all();

        if ($request->ajax())
        {
            return DataTables::of($bnk)
                ->addIndexColumn()
                ->editColumn('nama', function (Bank $bank) {
                    return $bank->nama_bank;
                })
                ->editColumn('alamat', function (Bank $bank) {
                    return $bank->alamat_bank;
                })
                ->editColumn('account', function (Bank $bank) {
                    return $bank->bank_account;
                })
                ->editColumn('nomor', function (Bank $bank) {
                    return $bank->nomor_rekening;
                })
                ->editColumn('is_active', function (Bank $bank) {
                    return $bank->is_active;
                })
                ->addColumn('action', function (Bank $bank) {
                    return "
                    <a href=". route('bank.edit', $bank->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.bankacc.bank')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('bank', $bank);

    }

    public function create(Request $request){
        $request->validate([
            'nama_bank' => 'required',
            'alamat_bank' => 'required',
            'bank_account' => 'required',
            'nomor_rekening' => 'required',
            'is_active' => 'required',
        ]);

        try{
            Bank::create([
                'nama_bank' => request('nama_bank'),
                'alamat_bank'  => request('alamat_bank'),
                'bank_account' => request('bank_account'),
                'nomor_rekening' => request('nomor_rekening'),
                'is_active' => request('is_active'),
            ]);

            return back()->with('success', 'Bank Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Bank already exist');
        }
    }

    public function edit(Bank $bank){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $bank = Bank::where('id', $bank->id)->first();

        return view('layouts.backend.pages.hrd.employee.bankacc.edit-bank', [
            'bank' => $bank,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
        ]);
    }

    public function store(Request $request){
        $validate = request()->validate([
            'nama_bank' => 'required',
            'alamat_bank' => 'required',
            'bank_account' => 'required',
            'nomor_rekening' => 'required',
            'is_active' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('bank.index')->with('danger', 'Bank Exist');
        }else{
            $dep = Bank::find($request->id);
            $dep->nama_bank = $request->nama_bank;
            $dep->alamat_bank = $request->alamat_bank;
            $dep->bank_account = $request->bank_account;
            $dep->nomor_rekening = $request->nomor_rekening;
            $dep->is_active = $request->is_active;
            $dep->save();

            return redirect()->route('bank.index')->with('success', 'Bank data '.$request->nama_department.' has been updated');
        }
    }
}
