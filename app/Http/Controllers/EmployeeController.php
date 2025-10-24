<?php

namespace App\Http\Controllers;

use App\Models\Agama;
use App\Models\Benefits;
use App\Models\Branch;
use App\Models\Contract;
use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\JadwalShiftEmployee;
use App\Models\Pendidikan;
use App\Models\Section;
use App\Models\Serikat;
use App\Models\Temp;
use App\Models\Training;
use App\Models\TrainingEmployee;
use App\Models\User;
use App\Models\UserSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;
use Yajra\DataTables\DataTables;



class EmployeeController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $branch = Branch::all();
        $depart = Department::all()->where('is_active',1);
        $divisi = Division::all()->where('is_active',1);
        $section = Section::all();
        $jabatan = Jabatan::all();
        $serikat = Serikat::all();
        $jadwal = JadwalShiftEmployee::all()->where('is_active',1);
        $pendidikan = Pendidikan::all();
        $agama = Agama::all();
        $emp = New Employee();
        $date_emp = NULL;
        $date_permanen = NULL;
        $start_contract = NULL;
        $end_contract = NULL;
        $employee = Employee::where('bm_os', '!=', '2')->get();

        if($request->input('check') == 0){     
            // Non Active
            $employee = $employee->where('is_active', '=', 0);
        }elseif($request->input('check') == 1){
            // Active
            $employee = $employee->where('is_active', '=', 1);
        }else{
            // All
            $employee = $employee;
        }

        
        if($request->input('check2') == 0){                 
            $employee = $employee;
        }else{
            $employee = $employee->where('fk_divisi', '=', $request->input('check2'));
        }

        if ($request->ajax())
        {
            return DataTables::of($employee)
                ->addIndexColumn()
                ->editColumn('finger', function (Employee $emp) {
                    return $emp->fingerprint_id;
                })
                ->editColumn('path', function (Employee $emp) {
                    return $emp->username->path;
                })
                ->editColumn('nik', function (Employee $emp) {
                    return $emp->nik;
                })
                ->editColumn('name', function (Employee $emp) {
                    return $emp->username->name;
                })
                ->editColumn('department', function (Employee $emp) {
                    return $emp->departments->nama_department;
                })
                ->editColumn('divisi', function (Employee $emp) {
                    return $emp->divisi->nama_divisions;
                })
                ->editColumn('fk_jadwal', function (Employee $emp) {
                    return $emp->shifter->group;
                })
                ->editColumn('is_active', function (Employee $emp) {
                    return $emp->is_active;
                })
                ->editColumn('is_pegawai_tetap', function (Employee $emp) {
                    return $emp->is_pegawai_tetap;
                })
                ->editColumn('bm_os', function (Employee $emp) {
                    return $emp->bm_os;
                })
                ->addColumn('action', function (Employee $emp) {
                    if($emp->is_pegawai_tetap == 0){
                        return "<a href=". route('employee.edit', $emp) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>&nbsp;
                        <a href=". route('contract.index', $emp) ." class='example-popover btn btn-xs btn-info' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Contract'><i class='icofont icofont-plus'></i></a>";
                    }else{
                        return "<a href=". route('employee.edit', $emp) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>";
                    }

                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.employee.manage.employee')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('emp', $emp)
        ->with('branch', $branch)
        ->with('depart', $depart)
        ->with('divisi', $divisi)
        ->with('section', $section)
        ->with('jabatan', $jabatan)
        ->with('serikat', $serikat)
        ->with('jadwal', $jadwal)
        ->with('pendidikan', $pendidikan)
        ->with('agama', $agama)
        ->with('date_emp', $date_emp)
        ->with('date_permanen', $date_permanen)
        ->with('start_contract', $start_contract)
        ->with('end_contract', $end_contract)
        ->with('users', $emp);


    }

    public function create(Request $request){

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg|max:2048',
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'branch' => 'required',
            'fingerprint_id' => 'required|unique:employees',
            'nik' => 'required|min:6|max:6|unique:employees',
            'fk_department_id' => 'required',
            'fk_divisi' => 'required',
            'fk_section' => 'required',
            'fk_jabatan' => 'required',
            'fk_jadwal' => 'required',
            'serikat' => 'required',
            // 'is_shift' => 'required',
            'is_pegawai_tetap' => 'required',
            // 'is_active' => 'required',
            'nomor_ktp' => 'required|min:16|max:16',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin_ktp' => 'required',
            'pendidikan' => 'required',
            'agama' => 'required',
            'provinsi_ktp' => 'required',
            'kabupaten_ktp' => 'required',
            'kecamatan_ktp' => 'required',
            'jam_kerja' => 'required',
            // 'kelurahan_ktp' => 'required',
            // 'desa_ktp' => 'required',
            // 'dusun' => 'required',
            // 'rw_ktp' => 'required',
            // 'rt_ktp' => 'required',
            'alamat_ktp' => 'required',
            'alamat_domisili' => 'required',
            // 'keterangan' => 'required',
            'nomor_telepon_1' => 'required|min:11|max:13',
            'nomor_telepon_2' => 'required|min:11|max:13',
        ]);

        // dd($result);

        try{
            // Images
            $file = $request->file('image');
            $imageName = time().'.'.$file->getClientOriginalExtension();
            $destinationPath = public_path().'/assets/images/user/original';
            $file->move($destinationPath, $imageName);
            $real_path = 'assets/images/user/original/'.$imageName;
            $path = Temp::latest()->take(1)->first();

            $date = Carbon::createFromFormat('d/m/Y', $request->tanggal_lahir)->format('Y-m-d');
            $tanggal_permanen = ($request->date_permanen == null ? null : Carbon::createFromFormat('d/m/Y', $request->date_permanen)->format('Y-m-d'));
            $tanggal_diterima = ($request->is_pegawai_tetap == 0 ? Carbon::createFromFormat('d/m/Y', $request->start_contract)->format('Y-m-d') : null );


            $user = User::create([
                'name' => request('name'),
                'last_name' => request('last_name'),
                'email' => request('email'),
                'password' => bcrypt('buanamegah'),
                'user_type' => 'user',
                'nomor_ktp' => request('nomor_ktp'),
                'tempat_lahir' => request('tempat_lahir'),
                'tanggal_lahir' => $date,
                'jenis_kelamin_ktp' => request('jenis_kelamin_ktp'),
                'pendidikan' => request('pendidikan'),
                'agama' => request('agama'),
                'provinsi_ktp' => request('provinsi_ktp'),
                'kabupaten_ktp' => request('kabupaten_ktp'),
                'kecamatan_ktp' => request('kecamatan_ktp'),
                'alamat_ktp' => request('alamat_ktp'),
                'alamat_domisili' => request('alamat_domisili'),
                'nomor_telepon_1' => request('nomor_telepon_1'),
                'nomor_telepon_2' => request('nomor_telepon_2'),
                'image_ktp' => $imageName,
                'path' => $path->path,
                'real_path' => $real_path,
                // 'kelurahan_ktp' => request('kelurahan_ktp'),
                // 'desa_ktp' => request('desa_ktp'),
                // 'dusun' => request('dusun'),
                // 'rw_ktp' => request('rw_ktp'),
                // 'rt_ktp' => request('rt_ktp'),
                // 'keterangan' => request('keterangan'),
            ]);

            $data = Employee::create([
                'user_id' => $user->id,
                'branch' => request('branch'),
                'fingerprint_id'  => request('fingerprint_id'),
                'nik' => request('nik'),
                'fk_department_id' => request('fk_department_id'),
                'fk_divisi' => request('fk_divisi'),
                'fk_section' => request('fk_section'),
                'fk_jabatan' => request('fk_jabatan'),
                'serikat' => request('serikat'),
                'fk_jadwal' => request('fk_jadwal'),
                'is_active' => request('is_active'),
                // 'is_shift' => request('is_shift'),
                'is_pegawai_tetap' => request('is_pegawai_tetap'),
                'is_active' => 1,
                'jam_kerja' => request('jam_kerja'),
                'tanggal_diterima' => $tanggal_diterima,
                'tanggal_permanen' => $tanggal_permanen,
            ]);

            UserSetting::create([
                'user_id' => $user->id,
                'avatar' => $path->path,
            ]);

            Benefits::create([
                'fk_pegawai' => $data->user_id,
                'fk_status_payment' => 1,
                'fk_kelompok_costing' => 1,
                'fk_bank' => 1,
                'gaji_pokok' => 0,
                'gaji_tunjangan' => 0,
                'nomor_rekening' => 0,
                'nomor_npwp' => 0,
                'uang_makan' => 0,
                'uang_transport' => 0,
            ]);

            if($request->is_pegawai_tetap == 0){
                // dd('masuk');
                $start_contract = Carbon::createFromFormat('d/m/Y', $request->start_contract)->format('Y-m-d');
                $end_contract = Carbon::createFromFormat('d/m/Y', $request->end_contract)->format('Y-m-d');
                Contract::create([
                    'employee_id' => $user->id,
                    'start_contract' => $start_contract,
                    'end_contract' => $end_contract,
                    'old_nik' => request('nik'),
                    'status_kontrak' => 1,
                ]);
            }

            return back()->with('success', 'Employee Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Employee already exist');
        }
    }

    public function upload(Request $request)
    {

        $folderPath = public_path('assets/images/user/');

        $image_parts = explode(";base64,", $request->image);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);

        $imageName = time() . '.jpg';

        $imageFullPath = $folderPath.$imageName;
        $path = substr($imageFullPath, strpos($imageFullPath, "public") + 7);

        file_put_contents($imageFullPath, $image_base64);

        $saveFile = new Temp();
        $saveFile->name = $imageName;
        $saveFile->path = $path;
        $saveFile->save();

        return response()->json(['success'=>'Crop Image Uploaded Successfully']);
    }

    public function edit(Employee $emp){
        // dd($emp);
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $users = User::where('id', $emp->user_id)->first();

        $result = Contract::where('employee_id', $emp->user_id)
                ->where('status_kontrak', 1)
                ->first();

        $start_contract  = ($result == null ? null : Carbon::parse($result->start_contract)->format('m/d/Y'));
        $end_contract  = ($result == null ? null : Carbon::parse($result->end_contract)->format('m/d/Y'));

        $date_emp = Carbon::parse($users->tanggal_lahir)->format('d/m/Y');
        $date_permanen = ($emp->tanggal_permanen == null ? null : Carbon::parse($emp->tanggal_permanen)->format('m/d/Y'));

        $branch = Branch::all();
        $depart = Department::all()->where('is_active',1);
        $divisi = Division::all()->where('is_active',1);
        $section = Section::all();
        $jabatan = Jabatan::all();
        $serikat = Serikat::all();
        $jadwal = JadwalShiftEmployee::all()->where('is_active',1);
        $pendidikan = Pendidikan::all();
        $agama = Agama::all();

        return view('layouts.backend.pages.hrd.employee.manage.edit-employee', [
            'emp' => $emp,
            'data' => $data,
            'profile' => $profile,
            'dept' => $dept,
            'depart' => $depart,
            'branch' => $branch,
            'users' => $users,
            'divisi' => $divisi,
            'section' => $section,
            'jabatan' => $jabatan,
            'serikat' => $serikat,
            'jadwal' => $jadwal,
            'pendidikan' => $pendidikan,
            'agama' => $agama,
            'date_emp' => $date_emp,
            'date_permanen' => $date_permanen,
            'start_contract' => $start_contract,
            'end_contract' => $end_contract,
        ]);
    }

    public function store(Request $request){

        $request->validate([
            // 'image' => 'required|image|mimes:jpg,jpeg|max:2048',
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'branch' => 'required',
            // 'fingerprint_id' => 'required|unique:employees',
            // 'nik' => 'required|min:6|max:6|unique:employees',
            'fk_department_id' => 'required',
            'fk_divisi' => 'required',
            'fk_section' => 'required',
            'fk_jabatan' => 'required',
            'fk_jadwal' => 'required',
            'serikat' => 'required',
            // 'is_shift' => 'required',
            'is_pegawai_tetap' => 'required',
            'is_active' => 'required',
            'nomor_ktp' => 'required|min:16|max:16',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin_ktp' => 'required',
            'pendidikan' => 'required',
            'agama' => 'required',
            'provinsi_ktp' => 'required',
            'kabupaten_ktp' => 'required',
            'kecamatan_ktp' => 'required',
            'jam_kerja' => 'required',
            // 'kelurahan_ktp' => 'required',
            // 'desa_ktp' => 'required',
            // 'dusun' => 'required',
            // 'rw_ktp' => 'required',
            // 'rt_ktp' => 'required',
            'alamat_ktp' => 'required',
            'alamat_domisili' => 'required',
            // 'keterangan' => 'required',
            'nomor_telepon_1' => 'required|min:11|max:13',
            'nomor_telepon_2' => 'required|min:11|max:13',
        ]);
        try{

            if($request->image != null){
                $file = $request->file('image');
                $imageName = time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path().'/assets/images/user/original';
                $file->move($destinationPath, $imageName);
                $real_path = 'assets/images/user/original/'.$imageName;
                $path = Temp::latest()->take(1)->first();
            }else{
                $path = $request->path;
                $imageName = $request->image_real;
                $real_path = 'assets/images/user/original/'.$imageName;
            }

            $date_emp = Carbon::createFromFormat('d/m/Y', $request->tanggal_lahir)->format('Y-m-d');
            $tanggal_permanen = ($request->is_pegawai_tetap != 1 ? null : Carbon::createFromFormat('d/m/Y', $request->date_permanen)->format('Y-m-d'));
            $image = 'default.jpg';
            $path_default = 'assets/images/user/default.jpg';
            // dd($request->user_id);

            $emp = Employee::where('user_id',$request->user_id)->first();
            $emp->branch = $request->branch;
            $emp->fingerprint_id = $request->fingerprint_id;
            $emp->nik = $request->nik;
            $emp->fk_department_id = $request->fk_department_id;
            $emp->fk_divisi = $request->fk_divisi;
            $emp->fk_section = $request->fk_section;
            $emp->fk_jabatan = $request->fk_jabatan;
            $emp->serikat = $request->serikat;
            $emp->fk_jadwal = $request->fk_jadwal;
            // $emp->is_shift = $request->is_shift;
            $emp->is_pegawai_tetap = $request->is_pegawai_tetap;
            $emp->is_active = $request->is_active;
            $emp->tanggal_permanen = $tanggal_permanen;
            $emp->jam_kerja = $request->jam_kerja;
            $emp->save();

            $users_update = User::find($emp->user_id);
            // $emp->kelurahan_ktp = $request->kelurahan_ktp;
            // $emp->desa_ktp = $request->desa_ktp;
            // $emp->dusun = $request->dusun;
            // $emp->rw_ktp = $request->rw_ktp;
            // $emp->rt_ktp = $request->rt_ktp;
            // $emp->keterangan = $request->keterangan;
            $users_update->name = $request->name;
            $users_update->last_name = $request->last_name;
            $users_update->email = $request->email;
            $users_update->nomor_ktp = $request->nomor_ktp;
            $users_update->tempat_lahir = $request->tempat_lahir;
            $users_update->tanggal_lahir = $date_emp;
            $users_update->jenis_kelamin_ktp = $request->jenis_kelamin_ktp;
            $users_update->pendidikan = $request->pendidikan;
            $users_update->agama = $request->agama;
            $users_update->provinsi_ktp = $request->provinsi_ktp;
            $users_update->kabupaten_ktp = $request->kabupaten_ktp;
            $users_update->kecamatan_ktp = $request->kecamatan_ktp;
            $users_update->alamat_ktp = $request->alamat_ktp;
            $users_update->alamat_domisili = $request->alamat_domisili;
            $users_update->nomor_telepon_1 = $request->nomor_telepon_1;
            $users_update->nomor_telepon_2 = $request->nomor_telepon_2;
            $users_update->image_ktp = ($request->image == null ? $imageName : $imageName);
            $users_update->path = ($request->image == null ? $path : $path->path);
            $users_update->real_path = ($request->image == null ? $real_path : $real_path);
            $users_update->save();

            $settings = UserSetting::where('user_id',$request->user_id)->first();
            $settings->avatar = ($users_update->path == null ? $path_default : $users_update->path);
            $settings->save();

            if($request->is_active==0){
                $benefit_active = Benefits::where('fk_pegawai', $request->user_id)->first();
                $benefit_active->is_active = 0;
                $benefit_active->save();

                $users_active = User::where('id', $request->user_id)->first();
                $users_active->is_active = 0;
                $users_active->save();
            }


            return redirect()->route('employee.index')->with('success', 'Employee data '.$request->name.' has been updated');

        }catch (Throwable $e) {
            // dd($e);
            return back()->with('warning', 'Employee data error wrong input '.$e);
        }
    }

    // Training Employee
    public function trainempindex(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $training = Training::all();
        $list = New Training();

        $employee = Employee::join('users', 'users.id', '=', 'employees.user_id')
                            ->where('employees.is_active', 1)
                            ->get();

        if ($request->ajax()) {
            return DataTables::of($employee)
                ->addIndexColumn()
                ->editColumn('nik', function (Employee $emptrain) {
                    return $emptrain->nik;
                })
                ->editColumn('name', function (Employee $emptrain) {
                    return $emptrain->name;
                })
                ->editColumn('bagian', function (Employee $emptrain) {
                    return $emptrain->departments->is_produksi;
                })
                ->editColumn('department', function (Employee $emptrain) {
                    return $emptrain->departments->nama_department;
                })
                ->addColumn('action', function (Employee $emptrain) {
                    return "
                    <button onclick='addName($emptrain->id,`$emptrain->name`, $emptrain->departments)' class='btn btn-success btn-xs'>Add</button>
                ";
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.training.emptrain.emptrain')
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept)
                ->with('employee', $employee)
                ->with('list_training', $training)
                ->with('list', $list);
    }

    // Training Store
    public function trainemplcreate(Request $request){
        if($request->fk_pegawai != null){
            $ct_done = 0;
            $jenis = Training::where('id', $request->fk_training)->first();

            foreach ($request->fk_pegawai as $fk_pegawai) {
                $ct_ikut = TrainingEmployee::where('employee_id', '=', $fk_pegawai)
                    ->where('fk_training', '=', $request->fk_training)->count();

                $dept_id = Employee::where('id', $fk_pegawai)->first();

                if ($ct_ikut == 0) {
                    $newData = new TrainingEmployee();
                    $newData->employee_id = $fk_pegawai;
                    $newData->fk_training = $request->fk_training;
                    $newData->fk_department = $dept_id->fk_department_id;
                    $newData->training_start = ($jenis->tgl_pelaksanaan == null ? null : $jenis->tgl_pelaksanaan);
                    $newData->training_end = ($jenis->tgl_selesai == null ? null : $jenis->tgl_selesai);
                    $newData->status = 0;
                    $newData->save();
                } else {
                    $ct_done += 1;
                }
            }
            if ($ct_done > 0) {
                return back()->with('warning', 'Employee Training already exist');
            } else {
                return back()->with('success', 'Employee Training Created Succesfull');
            }
        }else{
            return back()->with('warning', 'Employee Canot Be Empty');
        }
    }

    // Training View Employee
    public function trainemplview(Request $request, Training $trn){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $emplview = TrainingEmployee::all()->where('fk_training', $trn->id);

        if ($request->ajax()) {
            return DataTables::of($emplview)
                ->addIndexColumn()
                ->editColumn('nik', function (TrainingEmployee $emptrain) {
                    return $emptrain->emplview->nik;
                })
                ->editColumn('name', function (TrainingEmployee $emptrain) {
                    return $emptrain->emplview->username->name;
                })
                ->editColumn('jenis', function (TrainingEmployee $emptrain) {
                    return $emptrain->empltrain->nama_training;
                })
                ->editColumn('training_start', function (TrainingEmployee $emptrain) {
                    return Carbon::parse($emptrain->training_start)->format('d/M/Y H:i');
                })
                ->editColumn('training_end', function (TrainingEmployee $emptrain) {
                    return Carbon::parse($emptrain->training_end)->format('d/M/Y H:i');
                })
                ->editColumn('diff', function (TrainingEmployee $emptrain) {
                    $actual_start_at = Carbon::parse($emptrain->training_start);
                    $actual_end_at   = Carbon::parse($emptrain->training_end);
                    $mins            = $actual_end_at->diffInMinutes($actual_start_at, true);

                    // dd($mins);
                    if($mins == 0 | $mins == null){
                        return "-";
                    }else{
                        return  "".($mins/60)." jam (".($mins)." menit)";
                    }
                })
                ->editColumn('status', function (TrainingEmployee $emptrain) {
                    return $emptrain->status;
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.training.emptrain.view-emptrain')
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept)
                ->with('trn', $trn);

    }

    // Training Employee
    public function trainall(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();

        $training = TrainingEmployee::all();

        if ($request->ajax()) {
            return DataTables::of($training)
                ->addIndexColumn()
                ->editColumn('nik', function (TrainingEmployee $emptrain) {
                    return $emptrain->emplview->nik;
                })
                ->editColumn('nama', function (TrainingEmployee $emptrain) {
                    return $emptrain->emplview->users->name;
                })
                ->editColumn('jenis', function (TrainingEmployee $emptrain) {
                    return $emptrain->empltrain->nama_training;
                })
                ->editColumn('training_start', function (TrainingEmployee $emptrain) {
                    return Carbon::parse($emptrain->training_start)->format('d/M/Y H:i');
                })
                ->editColumn('training_end', function (TrainingEmployee $emptrain) {
                    return Carbon::parse($emptrain->training_end)->format('d/M/Y H:i');
                })
                ->editColumn('diff', function (TrainingEmployee $emptrain) {
                    $actual_start_at = Carbon::parse($emptrain->training_start);
                    $actual_end_at   = Carbon::parse($emptrain->training_end);
                    $mins            = $actual_end_at->diffInMinutes($actual_start_at, true);

                    // dd($mins);
                    if($mins == 0 | $mins == null){
                        return "-";
                    }else{
                        return  "".($mins/60)." jam (".($mins)." menit)";
                    }
                })
                ->editColumn('status', function (TrainingEmployee $emptrain) {
                    return $emptrain->status;
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.training.emptrain.view-training-all')
                ->with('data', $data)
                ->with('profile', $profile)
                ->with('dept', $dept);
    }

     // Profile Employee
    public function profile(){
        $user = Auth()->user();
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $branch = Branch::all();

        $pegawai = Employee::join('users', 'users.id', 'employees.user_id')
                            ->where('user_id', $user->id)->first();
        // dd($pegawai);

        return view('layouts.backend.pages.setting.profile.employee-profile')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('pegawai', $pegawai);

    }

    public function detailstore(Request $request){
        $emp = Employee::where('nik', $request->nik)->first();

        if($emp!=null){
            $user = User::find($emp->user_id);
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->nomor_telepon_2 = $request->nomor_telepon_2;
            $user->alamat_domisili = $request->alamat_domisili;
            $user->save();

            return back()->with('success', 'Employee Profile Updated Succesfull');
        }else{
            return back()->with('warning', 'Employee Data Not Found');
        }
        

        
    }

}
