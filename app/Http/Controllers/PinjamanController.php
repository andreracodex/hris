<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\LoanOption;
use App\Models\Pinjaman;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class PinjamanController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $emp = Employee::select('employees.*', 'users.name', 'departments.nama_department')
                        ->join('users', 'users.id', '=', 'employees.user_id')
                        ->join('departments', 'departments.id', '=', 'employees.fk_department_id')
                        ->where('employees.is_active', 1)
                        ->get();

        $loan = new Pinjaman();

        $pinj = Pinjaman::all();
        $loan_option = LoanOption::all();

        if ($request->ajax())
        {
            return DataTables::of($pinj)
                ->addIndexColumn()
                ->editColumn('name', function (Pinjaman $pinjaman) {
                    return $pinjaman->employee->username->name;
                })
                ->editColumn('department', function (Pinjaman $pinjaman) {
                    return $pinjaman->employee->departments->nama_department;
                })
                ->editColumn('pinjaman', function (Pinjaman $pinjaman) {
                    return $pinjaman->jumlah_pinjaman_awal;
                })
                ->editColumn('cicilan', function (Pinjaman $pinjaman) {
                    return $pinjaman->jumlah_cicilan;
                })
                ->editColumn('terbayar', function (Pinjaman $pinjaman) {
                    return $pinjaman->jumlah_pinjaman_terbayar.'+'.$pinjaman->jumlah_cicilan;
                })
                ->editColumn('bulan', function (Pinjaman $pinjaman) {
                    return  $pinjaman->cicilan.'/'.$pinjaman->banyak_cicilan;
                })
                ->editColumn('jenis', function (Pinjaman $pinjaman) {
                    return $pinjaman->jenis_pinjaman;
                })
                ->editColumn('created_at', function (Pinjaman $pinjaman) {
                    return Carbon::parse($pinjaman->created_at)->format('d/M/Y');
                })
                ->editColumn('status', function (Pinjaman $pinjaman) {
                    return $pinjaman->status;
                })
                ->addColumn('action', function (Pinjaman $pinjaman) {
                    return "
                    <a href=". route('loan.detail', $pinjaman->id) ." class='example-popover btn btn-xs btn-primary' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='View Data'><i class='icofont icofont-eye'></i></a>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.pinjaman.pinjaman')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('loan', $loan)
        ->with('emp', $emp)
        ->with('loan_option', $loan_option)
        ;
    }

    public function create(Request $request){
        $request->validate([
            'employee_id' => 'required',
            'pinjaman' => 'required',
            'bulan' => 'required',
            'jenis_pinjaman' => 'required',
        ]);

        try{
            $loan = LoanOption::where('id', $request->jenis_pinjaman)->first();
            $rate = $request->pinjaman * ($loan->value/100);
            $jumlah_cicilan = ($request->pinjaman/$request->bulan) + $rate;

            $pinjaman = Pinjaman::where('employee_id', $request->employee_id)
                                ->where('status', 0)
                                ->where('jenis_pinjaman', $request->jenis_pinjaman)
                                ->latest()
                                ->first();

            if($pinjaman == null){
                Pinjaman::create([
                    'employee_id' => request('employee_id'),
                    'jumlah_pinjaman_awal' => request('pinjaman'),
                    'banyak_cicilan'  => request('bulan'),
                    'bunga'  => $loan->value,
                    'jenis_pinjaman' => request('jenis_pinjaman'),
                    'jumlah_cicilan' => $jumlah_cicilan,
                ]);

                return back()->with('success', 'Pinjaman Created Succesfull');
            }else{
                return back()->with('warning', 'Sudah pernah meminjam dan status belum lunas');
            }
        }catch (Throwable $e) {
            report($e);
            return back()->with('warning', 'Pinjaman already exist');
        }
    }

    public function detail(Pinjaman $loan){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $detail = User::join('employees', 'employees.user_id', '=', 'users.id')
                        ->join('departments', 'departments.id', '=', 'employees.fk_department_id')
                        ->leftJoin('divisions', 'divisions.id', '=', 'employees.fk_divisi')
                        ->where('users.id', '=', $loan->employee_id)
                        ->first();
        // dd($detail);

        return view('layouts.backend.pages.hrd.employee.pinjaman.partials.form-detail-pinjaman')
        ->with('loan', $loan)
        ->with('detail', $detail)
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept);
    }

    public function store(){

    }
}
