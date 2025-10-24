<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\Training;
use App\Models\TrainingEmployee;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    public function index(Request $request){
        $location = location($request->ip() == '::1' ? '36.67.32.45' : $request->ip());
        $user = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        Session::push('user',[
            'name' => $user->name,
            'email' => $user->email,
        ]);

        $employee = Employee::where('is_active', 1)
                        ->where('bm_os', '!=', 2)
                        ->get();

        $jml_pgw = Employee::select(DB::raw('count(*) as is_active'))
                                ->where('is_active',1)
                                ->where('bm_os', '!=', 2)
                                ->first();

        $train_active = Training::select(DB::raw('count(*) as is_active'))
                                ->where('is_active',1)
                                ->first();

        $train_done = Training::select(DB::raw('count(*) as is_active'))
                                ->where('is_active',0)
                                ->first();

        $jml_dept = Department::select(DB::raw('count(*) as is_active'))
                                ->where('is_active',1)
                                ->first();

        $startDate = Carbon::now()->format('Y-m-d');
        $endDate = Carbon::now()->addDays(30)->format('Y-m-d');

        $contract_end = Contract::join('users', 'users.id', '=', 'contracts.employee_id')
                                ->join('employees', 'employees.user_id', '=', 'contracts.employee_id')
                                ->join('departments', 'departments.id', '=', 'employees.fk_department_id')
                                ->where('status_kontrak', 1)
                                ->where('end_contract','>=', $startDate)
                                ->where('end_contract','<=',$endDate)
                                ->get();

        $nem_employee = Employee::join('users', 'users.id', '=', 'employees.user_id')
                                ->join('departments', 'departments.id', '=', 'employees.fk_department_id')
                                ->orderBy('employees.user_id', 'desc')
                                ->where('employees.bm_os','=', 0)
                                ->take(5)
                                ->get();

        // $jadwal_kerja = JadwalKerja::all();
        $date_start = "01-2023";

        if($user->user_type == 'admin'){
            return view('layouts.backend.pages.dashboard')
            ->with('data', $data)
            ->with('profile', $profile)
            ->with('location', $location)
            ->with('dept', $dept)
            ->with('jml_pgw', $jml_pgw)
            ->with('jml_dept', $jml_dept)
            ->with('train_active', $train_active)
            ->with('train_done', $train_done)
            ->with('contract_end', $contract_end)
            ->with('nem_employee', $nem_employee);
        }else{
            return view('layouts.backend.pages.dashboard-user')
            ->with('data', $data)
            ->with('profile', $profile)
            ->with('location', $location)
            ->with('dept', $dept)
            ->with('date_start', $date_start)
            ->with('employee', $employee);

        }

    }

    public function jadwal_kerja(Request $request){
        $user = Auth()->user();
        $pegawai = Employee::where('id', $user->id)->first();
        $data_table = JadwalShift::all()
                                ->where('fk_finger', $pegawai->fingerprint_id);

        if($request->input('bulan_id')){
            // dd('masuk1');
            $start = Carbon::createFromFormat('d-m-Y', "01-".$request->bulan_id)->firstOfMonth()->format('Y-m-d H:i:s');
            $end = Carbon::createFromFormat('d-m-Y H:i:s', "01-".$request->bulan_id. "23:59:59")->endOfMonth()->format('Y-m-d H:i:s');

            $data_table = $data_table->whereBetween('jadwal_masuk', [$start, $end]);
        }

        if ($request->ajax()){
            return DataTables::of($data_table)
            ->addIndexColumn()
            ->editColumn('nama', function (JadwalShift $jdwl) {
                return $jdwl->users->name;
            })
            ->editColumn('tanggal', function (JadwalShift $jdwl) {
                return Carbon::parse($jdwl->jadwal_masuk)->format('d-M-Y');
            })
            ->editColumn('masuk', function (JadwalShift $jdwl) {
                if($jdwl->masuk_jam == null){
                    return '-';
                }else{
                    return Carbon::parse($jdwl->masuk_jam)->format('d/m/Y H:i');
                }
            })
            ->editColumn('pulang', function (JadwalShift $jdwl) {
                if($jdwl->pulang_jam == null){
                    return '-';
                }else{
                    return Carbon::parse($jdwl->pulang_jam)->format('d/m/Y H:i');
                }
            })
            ->editColumn('status', function (JadwalShift $jdwl) {
                if($jdwl->flag == 0){
                    return $jdwl->check;
                }else{
                    return $jdwl->flag;
                }
                
            })
            ->make(true);
        }else{
            return 404;
        }
    }

    public function jadwal_admin(Request $request){
        $id = Auth::user()->id;
        $data_table = JadwalShift::all();

        if($request->input('employee_id') != null){
            $data_table = $data_table->where('user_id', $request->input('employee_id'));
        }else{
            $data_table = $data_table->where('user_id',  $id);
        }
        if($request->input('bulan_id')){
            // dd('masuk1');
            $start = Carbon::createFromFormat('d-m-Y', "01-".$request->bulan_id)->firstOfMonth()->format('Y-m-d H:i:s');
            $end = Carbon::createFromFormat('d-m-Y H:i:s', "01-".$request->bulan_id. "23:59:59")->endOfMonth()->format('Y-m-d H:i:s');

            $data_table = $data_table->whereBetween('jadwal_masuk', [$start, $end]);
            
        }

        if ($request->ajax()){
            return DataTables::of($data_table)
            ->addIndexColumn()
            ->editColumn('nama', function (JadwalShift $jdwl) {
                return $jdwl->users->name;
            })
            ->editColumn('tanggal', function (JadwalShift $jdwl) {
                return Carbon::parse($jdwl->jadwal_masuk)->format('d-M-Y');
            })
            ->editColumn('masuk', function (JadwalShift $jdwl) {
                if($jdwl->masuk_jam == null){
                    return '-';
                }else{
                    return Carbon::parse($jdwl->masuk_jam)->format('d/m/Y H:i');
                }
            })
            ->editColumn('pulang', function (JadwalShift $jdwl) {
                if($jdwl->pulang_jam == null){
                    return '-';
                }else{
                    return Carbon::parse($jdwl->pulang_jam)->format('d/m/Y H:i');
                }
            })
            ->editColumn('status', function (JadwalShift $jdwl) {
                if($jdwl->flag == 0){
                    return $jdwl->check;
                }else{
                    return $jdwl->flag;
                }
                
            })
            ->make(true);
        }else{
            return 404;
        }
    }

    public function listtrain(Request $request){
        $test_start = date("Y-01-01");
        $test_end = date("Y-12-31");

        $training_group = TrainingEmployee::select('fk_department')
                            ->whereBetween('training_start', [$test_start, $test_end])
                            ->groupBy('fk_department')
                            ->get();
        $training_count = count($training_group);

        // departments.nama_department,
        $training = TrainingEmployee::select(
                    DB::raw('
                            departments.nama_department,
                            (SUM(TIMESTAMPDIFF(HOUR, training_start, training_end))/2080) as hours
                        ')
                    )
                    ->join('departments', 'departments.id', '=', 'training_employee.fk_department')
                    ->whereBetween('training_start', [$test_start, $test_end])
                    ->groupBy('fk_department')
                    ->get();

        return response()->json($training);
    }

    public function listgen()
    {
        $bm = Employee::selectRaw("
        SUM(CASE
                WHEN is_pegawai_tetap = 0 THEN 1
                ELSE 0
                END) AS Contract,
            SUM(CASE
                WHEN is_pegawai_tetap = 1 THEN 1
                ELSE 0
                END) AS Tetap
        ")
        ->where('is_active', 1)
        ->where('bm_os', '!=', 2)
        ->get();

        $client = new Client(); //GuzzleHttp\Client

            $url = "http://172.21.0.3/api/emptotal";
            $response = $client->request('GET', $url, [
                'verify'  => true,
            ]);

            $os = json_decode($response->getBody(), true);
            // dd($os[0]['jumlah']);

        $collection = new Collection([
            ['label' =>  'BM Contract', 'jumlah'    =>  $bm[0]['Contract']],
            ['label' =>  'BM Tetap', 'jumlah'    =>  $bm[0]['Tetap']],
            ['label' =>  'OS Contract', 'jumlah'    => $os[0]['jumlah']],
        ]);


        return response()->json($collection);
    }
}
