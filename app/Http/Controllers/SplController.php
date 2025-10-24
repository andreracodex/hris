<?php

namespace App\Http\Controllers;

use App\Models\Benefits;
use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\JadwalShift;
use App\Models\Setting;
use App\Models\Spl;
use App\Models\SplOption;
use App\Models\User;
use App\Models\UserSetting;
use Carbon\Carbon;
use DateTime;
use Facade\FlareClient\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\Empty_;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class SplController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $spl_option = SplOption::all();
        $divisi = Division::all()->where('is_active', 1);

        $date_start = null;
        $spl = new Spl();
        $spl_list = Spl::whereNotNull('division_id')
                        ->get();
                        
        if($request->input('division') == 0){
            $spl_list = $spl_list;
        }else{
            $spl_list = $spl_list->where('division_id', $request->input('division'));
        }

        if($request->input('active') == null){
            $spl_list = $spl_list->whereNotNull('spl_status');
        }else{
            $spl_list = $spl_list->where('spl_status', $request->active);
        }

        if ($request->ajax())
        {
            return DataTables::of($spl_list)
                ->editColumn('id', function (Spl $spl) {
                    return $spl->id;
                })
                ->addIndexColumn()
                ->editColumn('name', function (Spl $spl) {
                    return $spl->splemp->username->name;
                })
                ->editColumn('department', function (Spl $spl) {
                    return $spl->splemp->departments->nama_department;
                })
                ->editColumn('create_date', function (Spl $spl) {
                    return Carbon::parse($spl->spl_create_date)->format('d/M/Y');
                })
                ->editColumn('spl_start', function (Spl $spl) {
                    if($spl->spl_start == null){
                        return '-';
                    }else{
                        return Carbon::parse($spl->spl_start)->format('H:i');
                    }

                })
                ->editColumn('spl_end', function (Spl $spl) {
                    if($spl->spl_end == null){
                        return '-';
                    }else{
                        return Carbon::parse($spl->spl_end)->format('H:i');
                    }
                })
                ->editColumn('jumlah_jam', function (Spl $spl) {
                    return $spl->jumlah_jam;
                })
                ->editColumn('kabag', function (Spl $spl) {
                    return $spl->kabag_br_code;
                })
                ->editColumn('manager', function (Spl $spl) {
                    return $spl->manager_br_code;
                })
                ->editColumn('spl_status', function (Spl $spl) {
                    return $spl->spl_status;
                })
                ->editColumn('spl_type', function (Spl $spl) {
                    return $spl->type_lembur;
                })
                ->editColumn('is_active', function (Spl $spl) {
                    return $spl->is_active;
                })
                ->addColumn('action', function (Spl $spl) {
                    if($spl->spl_status == 0){
                        return "
                        <a href=". route('spl.edit', $spl->id) ." class='btn btn-warning btn-xs' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>&nbsp;";
                    }else{

                    }
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.employee.spl.spl')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('date_start', $date_start)
        ->with('spl', $spl)
        ->with('spl_option', $spl_option)
        ->with('divisi', $divisi)
        ;
    }

    public function create(Request $request){
        $request->validate([
            'tanggal' => 'required',
            'division_id' => 'required',
            'jenis' => 'required',
        ]);

        try{
            DB::beginTransaction();
            if($request->spl_id == null){
                return back()->with('warning', 'SPL Employee Canot Be Empty');
            }

            $shift_akhir = Carbon::createFromFormat('d/m/Y', $request->tanggal)->addDay(1)->format('Y-m-d');
            $tanggal = Carbon::createFromFormat('d/m/Y', $request->tanggal)->format('Y-m-d');
            $dept_id = $request->division_id;
            $jenis = $request->jenis;
            $spl_option = $request->spl_option;

            $spl_id = (array_values(array_filter($request->spl_id)));
            $jam_awal = (array_values(array_filter($request->jam_awal)));
            $jam_akhir = (array_values(array_filter($request->jam_akhir)));
            $keterangan = (array_values(array_filter($request->keterangan)));
            
            // dd($spl_id, $jam_awal, $jam_akhir);
            foreach ($spl_id as $key => $input){

                //print_r($data);
                $employee_id = isset($spl_id[$key]) ? $spl_id[$key] : null;
                $start_date = isset($jam_awal[$key]) ? $jam_awal[$key] : null;
                $end_date = isset($jam_akhir[$key]) ? $jam_akhir[$key] : null;
                $keterangan = isset($keterangan[$key]) ? $keterangan[$key] : null;

                $jam_start = strtotime($start_date);
                $jam_end = strtotime($end_date);
                $jam = (($jam_end - $jam_start)/3600);
                $status = (int)floor($jam);
                
                $awal = Carbon::createFromFormat('Y-m-d H:i', $tanggal.' '.$start_date);
                // $akhir = date('Y-d-m H:i', strtotime($request->tanggal.''.$end_date));
                
                if($status < 0){
                    $shifttiga = Carbon::createFromFormat('Y-m-d H:i', $shift_akhir.''.$end_date);
                    $status = timeDiff($awal, $shifttiga);
                }
                            
                if($jam_awal != null || $jam_akhir != null){
                
                    if($jenis == 0){
                         // check
                        $spl1 = Spl::whereDate('spl_create_date', $tanggal)
                                ->where('employee_id', $employee_id)
                                ->count();

                        // Check SPL 
                        if($spl1 > 1){
                            $emp = Employee::where('user_id', $employee_id)->first();
                            return back()->with('warning', 'SPL sudah ada '.$emp->username->name.'');
                        }

                        // Over Time        
                        $total_jam = $status;
                        $amount1 = 0;
                        $amount2 = 0;
                        $spl_status = 0;

                        $ress = Benefits::where('fk_pegawai', $employee_id)->first();
                        // $total_pendapatan = ($ress->gaji_pokok + $ress->gaji_tunjangan);

                        // dd($ress);
                        if($ress->gaji_pokok == null || $ress->gaji_pokok == 0){
                            return back()->with('warning', 'Gaji Belum ada hubungi HRD');
                        }

                        $total_pendapatan = ($ress->gaji_pokok);
                        

                        if($status >= 1){
                            $amount1 = (1.5 * (1/173) * $total_pendapatan);
                            $status = ($status-1);
                            $tangkap_jam_1 = 1;
                            if($status == 0){
                                $tangkap_jam_2 = 0;
                            }
                        }if($status >=1){
                            $amount2 = ((2 * (1/173) * $total_pendapatan) * $status);
                            $tangkap_jam_2 = $status;
                            
                        }

                        // dd($jam_awal, $jam_akhir);
                        $data = array(
                            'employee_id' => isset($employee_id) ? $employee_id : null,
                            'division_id' => isset($dept_id) ? $dept_id : null,
                            'spl_create_date' =>isset($tanggal) ? $tanggal : null,
                            'type_lembur' => isset($jenis) ? $jenis : null,
                            'spl_option' => $spl_option,
                            'spl_start' => isset($start_date) ? $start_date : null,
                            'spl_end' => isset($end_date) ? $end_date : null,
                            'l1' => $tangkap_jam_1,
                            'l2' => $tangkap_jam_2,
                            'jumlah_jam' => $total_jam,
                            'amount' => ($spl_status == 2 ? ($amount1+$amount2) : null),
                            'keterangan' => isset($keterangan) ? $keterangan : '',
                        );
                    }else{

                        // Over Day
                        $total_jam = $status;

                         // check
                        $spl1 = Spl::whereDate('spl_create_date', $tanggal)
                        ->where('employee_id', $employee_id)
                        ->count();

                        // Check SPL 
                        if($spl1>1){
                            $emp = Employee::where('user_id', $employee_id)->first();
                            return back()->with('warning', 'SPL sudah ada '.$emp->username->name.'');
                        }

                        $ress = Benefits::where('fk_pegawai', $employee_id)->first();
                        // $total_pendapatan = ($ress->gaji_pokok + $ress->gaji_tunjangan);
                        $total_pendapatan = ($ress->gaji_pokok);
                        $spl_status = 0;
                        $amount = 0;

                        $ress = Benefits::where('fk_pegawai', $employee_id)->first();
                        // $total_pendapatan = ($ress->gaji_pokok + $ress->gaji_tunjangan);

                        // dd($ress);
                        if($ress->gaji_pokok == null || $ress->gaji_pokok == 0){
                            return back()->with('warning', 'Gaji Belum ada hubungi HRD');
                        }
                        $total_pendapatan = ($ress->gaji_pokok);

                        if($status >=1){
                            $amount = ((2 * (1/173) * $total_pendapatan) * $status);
                            $tangkap_jam_3 = 0;
                            $tangkap_jam_4 = $status;
                        }

                        $data = array(
                            'employee_id' => isset($employee_id) ? $employee_id : null,
                            'division_id' => isset($dept_id) ? $dept_id : null,
                            'spl_create_date' =>isset($tanggal) ? $tanggal : null,
                            'type_lembur' => isset($jenis) ? $jenis : null,
                            'spl_option' => $spl_option,
                            'spl_start' => isset($start_date) ? $start_date : null,
                            'spl_end' => isset($end_date) ? $end_date : null,
                            'l1' => $tangkap_jam_3,
                            'l2' => $tangkap_jam_4,
                            'jumlah_jam' => $total_jam,
                            'amount' => ($spl_status == 2 ? ($amount) : null),
                            'keterangan' => isset($keterangan) ? $keterangan : '',
                        );
                    }
                }else{
                    return back()->with('error', 'Date Can,t be Empty');
                }              
                Spl::create($data);
            }
            DB::commit();
            return back()->with('success', 'OK');
        }catch (Throwable $e){
            DB::rollback();
            return back()->with('error', 'Opps Something Wrong');
		}
    }

    public function edit(Spl $spl){

        $create_date  = ($spl->spl_create_date == null ? null : Carbon::parse($spl->spl_create_date)->format('m/d/Y'));
        $user = User::find($spl->employee_id);
        $spl_option = SplOption::all();

        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        return view('layouts.backend.pages.hrd.employee.spl.edit-spl')
                ->with('spl', $spl)
                ->with('create_date', $create_date)
                ->with('user', $user)
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept)
                ->with('spl_option', $spl_option);
    }

    public function store(Request $request){
        $request->validate([
            'spl_create_date' => 'required',
            'spl_start' => 'required',
            'spl_end' => 'required',
            'keterangan' => 'required',
            'type_lembur' => 'required'
        ]);
        
        $spldate = Carbon::createFromFormat('m/d/Y', $request->spl_create_date)->format('Y-m-d');
        $spl_dates = Carbon::createFromFormat('m/d/Y', $request->spl_create_date)->format('d/m/Y');
        $splstart = Carbon::createFromFormat('H:i', $request->spl_start)->format('H:i:s');
        $splend = Carbon::createFromFormat('H:i', $request->spl_end)->format('H:i:s');
        $spl_option = $request->spl_option;

        $jammasuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart)->toDateTimeString();
        $jampulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend)->toDateTimeString();
        
        
        $jammas = strtotime($jammasuk);
        $jampul = strtotime($jampulang);
        $selisih = ($jampul-$jammas)/3600;
        $jam = (int)floor($selisih);

        if($jam<=0){
            $awal = Carbon::createFromFormat('d/m/Y H:i:s', $spl_dates.' '.$splstart);
            $akhir = Carbon::createFromFormat('d/m/Y H:i:s', $spl_dates.' '.$splend);
            $jam = $akhir->addDay(1)->diffInHours($awal, true);
        }
    
        $keterangan = $request->keterangan;
        $type =  $request->type_lembur;
        
        $spl = Spl::find($request->id);

        try{
            $spl1 = Spl::whereDate('spl_create_date', $spldate)
                        ->where('employee_id', $spl->employee_id)
                        ->count();
        }catch (Throwable $e) {
            return back()->with('warning', 'SPL Canot Be Empty exist');
        }

        if($spl1>=2){
            return back()->with('warning', 'Cant Be Same Date');
        }

        if($type == 1){
            $spl->l1=0;
            $spl->l2=$jam;
        }else{
            $spl->l1=1;
            $spl->l2=($jam-1);
        }

        $spl->spl_create_date = $spldate;
        $spl->spl_start = $splstart;
        $spl->spl_end = $splend;
        $spl->keterangan = $keterangan;
        $spl->jumlah_jam = $jam;
        $spl->type_lembur = $type;
        $spl->spl_option = $spl_option;


        $spl->save(); 
        
        return redirect()->route('spl.index')->with('success', 'SPL Updated Succesfull');
    }

    public function getlist(Request $request){
        $emp_id =  Auth::user()->id;
        $res = Employee::where('user_id',$emp_id)->first();

        $data = Employee::leftJoin('users', 'users.id', '=', 'employees.user_id')
                        ->where('employees.is_active', '=', 1)
                        ->where('employees.bm_os', '!=', 2);

        if($request->input('check2')!=0){
            $data = $data->where('fk_divisi', '=', $request->input('check2'));
        }else{
            $data = $data;
        }

        // dd($data);
        if ($request->ajax()) {

            return DataTables::of($data)
            ->editColumn('spl_id', function (Employee $spl_create) {
                return $spl_create->user_id;
            })
            ->editColumn('nik', function (Employee $spl_create) {
                return $spl_create->nik;
            })
            ->editColumn('name', function (Employee $spl_create) {
                return $spl_create->username->name;
            })
            ->editColumn('divisi', function (Employee $spl_create) {
                return $spl_create->divisi->nama_divisions;
            })
            ->addColumn('jam_awal', function (Employee $spl_create) {
                $button = '<input class="form-control jam_awal" id="jam_awal_'.$spl_create->user_id.'" name="jam_awal[]" id="time" type="time" value="" data-bs-original-title="" title="">';
                return $button;
            })
            ->addColumn('jam_akhir', function (Employee $spl_create) {
                $button = '<input class="form-control jam_akhir" id="jam_akhir_'.$spl_create->user_id.'" name="jam_akhir[]" id="time" type="time" value="" data-bs-original-title="" title="">';
                return $button;
            })
            ->addColumn('ket', function (Employee $spl_create) {
                $button = '<textarea class="form-control" style="width:100%;" id="keterangan_'.$spl_create->user_id.'" rows="1" name="keterangan[]"></textarea>';
                return $button;
            })
            ->rawColumns([
                'spl_id',
                'date',
                'jam_awal',
                'jam_akhir',
                'ket'
            ])
            ->make(true);
        }
    }

    public function splall(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $employee = Employee::where('is_active', 1)->get();

        $spl_list = Spl::all();
        $spl = new Spl();
        
        if($request->input('employee_id') == 0){
            $spl_list = $spl_list->whereNotNull('employee_id');
        }else{
            $spl_list = $spl_list->where('employee_id', $request->input('employee_id'));
        }

        if($request->input('kabag')==0){
            $spl_list = $spl_list->whereNotNull('spl_status');
        }elseif($request->input('kabag')==1){
            // Rejected Kabag
            $spl_list = $spl_list->where('kabag_br_code', 1);
        }elseif($request->input('kabag')==2){
            // Approved Kabag
            $spl_list = $spl_list->where('kabag_br_code', 2);
        }elseif($request->input('kabag')==3){
            // Reject Manager
            $spl_list = $spl_list->where('manager_br_code', 1);
        }else{
            // Approved Manager
            $spl_list = $spl_list->where('manager_br_code', 2);
        }

        if($request->input('range')){
            $split = explode(" - ", $request->range);
            $start_date = $split[0];
            $end_date = $split[1];
            $starts = Carbon::createFromFormat('m/d/Y H:i:s', $start_date.' '."00:00:00".'')->format('Y-m-d H:i:s');
            $ends = Carbon::createFromFormat('m/d/Y H:i:s', $end_date.' '."23:59:59".'')->format('Y-m-d H:i:s');

            $spl_list = $spl_list->whereBetween('spl_create_date', [$starts, $ends]);
            
        }


        if ($request->ajax())
        {
            return DataTables::of($spl_list)
                // ->addIndexColumn()
                ->editColumn('ide', function (Spl $spl) {
                    return $spl->id;
                })
                ->editColumn('name', function (Spl $spl) {
                    return $spl->splemp->username->name;
                })
                ->editColumn('divisions', function (Spl $spl) {
                    return $spl->splemp->divisi->nama_divisions;
                })
                ->editColumn('create_date', function (Spl $spl) {
                    return Carbon::parse($spl->spl_create_date)->format('d/m/Y');
                })
                ->editColumn('spl_start', function (Spl $spl) {
                    if($spl->spl_start == null){
                        return '-';
                    }else{
                        return Carbon::parse($spl->spl_start)->format('H:i');
                    }

                })
                ->editColumn('spl_end', function (Spl $spl) {
                    if($spl->spl_end == null){
                        return '-';
                    }else{
                        return Carbon::parse($spl->spl_end)->format('H:i');
                    }
                })
                ->editColumn('jumlah_jam', function (Spl $spl) {
                    return $spl->jumlah_jam;
                })
                ->editColumn('l1', function (Spl $spl) {
                    return $spl->l1;
                })
                ->editColumn('l2', function (Spl $spl) {
                    return $spl->l2;
                })
                ->editColumn('actual_start', function (Spl $spl) {

                    $jadwals = JadwalShift::whereDate('jadwal_masuk', '=', [$spl->spl_create_date])
                                            ->where('user_id', $spl->employee_id)->first();
                    if($jadwals == null){
                        return "-";
                    }else{
                        return Carbon::parse($jadwals->masuk_jam)->format('d/m/Y H:i');
                    }
                })
                ->editColumn('actual_end', function (Spl $spl) {

                    $jadwals = JadwalShift::whereDate('jadwal_pulang', '=', [$spl->spl_create_date])
                                            ->where('user_id', $spl->employee_id)->first();
                    if($jadwals == null){
                        return "-";
                    }else{
                        return Carbon::parse($jadwals->pulang_jam)->format('d/m/Y H:i');
                    }
                })
                ->editColumn('jenis_spl', function (Spl $spl) {
                    return $spl->type_lembur;
                })
                ->editColumn('kabag_br_code', function (Spl $spl) {
                    return $spl->kabag_br_code;
                })
                ->editColumn('manager_br_code', function (Spl $spl) {
                    return $spl->manager_br_code;
                })
                ->editColumn('status_lembur', function (Spl $spl) {
                    return $spl->status_lembur;
                })
                ->editColumn('spl_status', function (Spl $spl) {
                    return $spl->spl_status;
                })
                ->editColumn('spl_hr', function (Spl $spl) {
                    return $spl->spl_status;
                })
                ->editColumn('amount', function (Spl $spl) {
                    if($spl->amount == null){
                        return "-";
                    }else{
                        return rupiah($spl->amount);
                    }
                })
                ->editColumn('keterangan', function (Spl $spl) {
                    return $spl->keterangan;
                })
                ->editColumn('spl_option', function (Spl $spl) {
                    return $spl->sploption->keterangan;
                })
                ->editColumn('is_active', function (Spl $spl) {
                    return $spl->is_active;
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.employee.spl.view-all-spl')
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept)
                ->with('employee', $employee)
                ->with('spl', $spl);
    }

    public function splalledit(Request $request){
        try{
            $spldate = Carbon::createFromFormat('d/m/Y', $request->create_date)->format('Y-m-d');
            $splstart = Carbon::createFromFormat('H:i', $request->spl_start)->format('H:i:s');
            $splend = Carbon::createFromFormat('H:i', $request->spl_end)->format('H:i:s');
            $splstatus = $request->spl_status;

            $spl = Spl::where('id', $request->ide)->first();

            if($spl->manager_br_code != 2){
                return false;
            }else{
                $type = $spl->type_lembur;

                $amount1 = 0;
                $amount2 = 0;
    
                $ress = Benefits::where('fk_pegawai', $spl->employee_id)->first();
                // $total_pendapatan = ($ress->gaji_pokok + $ress->gaji_tunjangan);
                $total_pendapatan = ($ress->gaji_pokok);
    
                if($splstatus == 2){
                    if($type == 0){
    
                        if($spl->jumlah_jam >= 1){
                            $amount1 = (1.5 * (1/173) * $total_pendapatan);
                            $status = ($spl->jumlah_jam-1);
    
                        }if($spl->jumlah_jam >=1){
                            $amount2 = ((2 * (1/173) * $total_pendapatan) * $status);
                        }
                    }else{
                        if($spl->jumlah_jam >=1){
                            $amount2 = ((2 * (1/173) * $total_pendapatan) * $spl->jumlah_jam);
                        }
                    }
                }
    
    
                if($splstatus == 2)
                    $spl->amount =  ($type == 0 ? ($amount1+$amount2) : ($amount2));
                else{
                    $splstatus = 1;
                    $spl->amount = 0;
                }
    
                
                $spl->spl_create_date = $spldate;
                $spl->spl_start =  $splstart; //add a default value here
                $spl->spl_end =  $splend; //add a default value here
                $spl->spl_status = $splstatus;
                $spl->is_active = ($splstatus == 0 ? 1 : 0);
                $spl->save();
    
                return back()->with('success', 'SPL berhasil di edit '.$spldate.'.');    
            }
        }catch (Throwable $spl) {
            Report($spl);

            return back()->with('warning', 'SPL edit tidak sesuai '.$spl.'.');
        }

    }

    public function editspldept(Request $request){

        try{
            $kabag_br_code = $request->kabag;
            $spldate = Carbon::createFromFormat('d/m/Y', $request->create_date)->format('Y-m-d');
            $splstart = Carbon::createFromFormat('H:i', $request->spl_start)->format('H:i:s');
            $splend = Carbon::createFromFormat('H:i', $request->spl_end)->format('H:i:s');

            $date_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart)->toDateTimeString();
            $date_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend)->toDateTimeString();

            // Real Date Edit
            $jammasuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart)->format('H:i:s');
            $jampulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend)->format('H:i:s');

            $jammas = strtotime($date_masuk);
            $jampul = strtotime($date_pulang);
            $selisih = ($jampul-$jammas)/3600;
            $jam = (int)floor($selisih);
            
            
            if($jam < 0){
                $date_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart);
                $date_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend);

                // Real Date Edit
                $jammasuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart)->format('H:i:s');
                $jampulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend)->format('H:i:s');

                $jam = $date_pulang->addDay(1)->diffInHours($date_masuk, true);
            }



            $spl = Spl::where('id', $request->ide)->first();
            if($spl->spl_create_date == $spldate){
                $spl->kabag_br_code = $kabag_br_code;
                $spl->kabag_aproved_date = ($kabag_br_code == 0 ? null : Carbon::now());
                $spl->jumlah_jam = $jam;
                $spl->spl_start = $jammasuk; 
                $spl->spl_end = $jampulang; 
                $spl->save();

                return back()->with('success', 'SPL berhasil di edit '.$spl.'.');
            }else{
                return false;
                return back()->with('warning', 'SPL edit tidak sesuai '.$spl.'.');
            }
        }catch (Throwable $spl) {
            Report($spl);
            return back()->with('warning', 'SPL edit tidak sesuai '.$spl.'.');
        }
    }

    public function editspldeptmanager(Request $request){
        try{
            $manager_br_code = $request->manager;
            $spldate = Carbon::createFromFormat('d/m/Y', $request->create_date)->format('Y-m-d');
            $splstart = Carbon::createFromFormat('H:i', $request->spl_start)->format('H:i:s');
            $splend = Carbon::createFromFormat('H:i', $request->spl_end)->format('H:i:s');

            $date_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart)->toDateTimeString();
            $date_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend)->toDateTimeString();

            // Real Date Edit
            $jammasuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart)->format('H:i:s');
            $jampulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend)->format('H:i:s');

            $jammas = strtotime($date_masuk);
            $jampul = strtotime($date_pulang);
            $selisih = ($jampul-$jammas)/3600;
            $jam = (int)floor($selisih);
            
            
            if($jam < 0){
                $date_masuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart);
                $date_pulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend);

                // Real Date Edit
                $jammasuk = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splstart)->format('H:i:s');
                $jampulang = Carbon::createFromFormat('Y-m-d H:i:s', $spldate.' '.$splend)->format('H:i:s');

                $jam = $date_pulang->addDay(1)->diffInHours($date_masuk, true);
            }



            $spl = Spl::where('id', $request->ide)->first();
            if($spl->spl_create_date == $spldate){
                $spl->manager_br_code = $manager_br_code;
                $spl->manager_aproved_date = ($manager_br_code == 0 ? null : Carbon::now());
                $spl->jumlah_jam = $jam;
                $spl->spl_start = $jammasuk; 
                $spl->spl_end = $jampulang; 
                $spl->save();

                return back()->with('success', 'SPL berhasil di edit '.$spl.'.');
            }else{
                return false;
                return back()->with('warning', 'SPL edit tidak sesuai '.$spl.'.');
            }
        }catch (Throwable $spl) {
            Report($spl);
            return back()->with('warning', 'SPL edit tidak sesuai '.$spl.'.');
        }
    }

    public function spldept(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $spl_list_dept = Spl::where('division_id', $dept->fk_divisi)
                        ->where('is_active', 1)
                        ->get();

        if ($request->ajax())
        {
            return DataTables::of($spl_list_dept)
                // ->addIndexColumn()
                ->editColumn('ide', function (Spl $spl) {
                    return $spl->id;
                })
                ->editColumn('name', function (Spl $spl) {
                    return $spl->splemp->username->name;
                })
                ->editColumn('department', function (Spl $spl) {
                    return $spl->splemp->departments->nama_department;
                })
                ->editColumn('create_date', function (Spl $spl) {
                    return Carbon::parse($spl->spl_create_date)->format('d/m/Y');
                })
                ->editColumn('spl_start', function (Spl $spl) {
                    if($spl->spl_start == null){
                        return '-';
                    }else{
                        return Carbon::parse($spl->spl_start)->format('H:i');
                    }

                })
                ->editColumn('spl_end', function (Spl $spl) {
                    if($spl->spl_end == null){
                        return '-';
                    }else{
                        return Carbon::parse($spl->spl_end)->format('H:i');
                    }
                })
                ->editColumn('jumlah_jam', function (Spl $spl) {
                    return $spl->jumlah_jam;
                })
                ->editColumn('actual_end', function (Spl $spl) {

                    $jadwals = JadwalShift::whereDate('jadwal_pulang', '=', [$spl->spl_create_date])
                                            ->where('user_id', $spl->employee_id)->first();
                    if($jadwals == null){
                        return "-";
                    }else{
                        return Carbon::parse($jadwals->pulang_jam)->format('d/m/Y H:i');
                    }
                })
                ->editColumn('kabag', function (Spl $spl) {
                    return $spl->kabag_br_code;
                })
                ->editColumn('kabag_br_code', function (Spl $spl) {
                    return $spl->kabag_br_code;
                })
                ->editColumn('manager', function (Spl $spl) {
                    return $spl->manager_br_code;
                })
                ->editColumn('manager_br_code', function (Spl $spl) {
                    return $spl->manager_br_code;
                })
                ->editColumn('status_lembur', function (Spl $spl) {
                    return $spl->status_lembur;
                })
                ->editColumn('amount', function (Spl $spl) {
                    if($spl->amount == null){
                        return "-";
                    }else{
                        return rupiah($spl->amount);
                    }
                })
                ->editColumn('keterangan', function (Spl $spl) {
                    return $spl->keterangan;
                })
                ->editColumn('is_active', function (Spl $spl) {
                    return $spl->is_active;
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.employee.spl.view-depart-spl')
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept);
    }

    public function delete($id){
        $data = Spl::find($id);
        if(isset($data)){
            $data->delete();
            return back()->with('deleted', 'SPL Deleted Succesfull');
        }else{
            return back()->with('warning', 'SPL Canot Be Empty exist');
        }
    }
}
