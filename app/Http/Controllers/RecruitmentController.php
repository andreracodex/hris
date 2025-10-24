<?php

namespace App\Http\Controllers;

use App\Models\Agama;
use App\Models\Pendidikan;
use App\Models\Recruitment;
use App\Models\RecruitmentDetail;
use App\Models\Temp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class RecruitmentController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $users = new Recruitment();
        $users_detail = new RecruitmentDetail();
        $pendidikan = Pendidikan::all();
        $agama = Agama::all();

        $recruitemnt = Recruitment::all();
        // ->where('is_active', 1);
        if ($request->ajax())
        {
            return DataTables::of($recruitemnt)
                ->addIndexColumn()
                ->editColumn('name', function (Recruitment $recruit) {
                    return $recruit->name." ".$recruit->last_name;
                })
                ->editColumn('last_name', function (Recruitment $recruit) {
                    return $recruit->last_name;
                })
                ->editColumn('email', function (Recruitment $recruit) {
                    return $recruit->email;
                })
                ->editColumn('alamat_domisili', function (Recruitment $recruit) {
                    return $recruit->alamat_domisili;
                })
                ->addColumn('action', function (Recruitment $recruit) {
                    return "
                        <a href=". route('recruit.edit', $recruit->id) ." class='example-popover btn btn-xs btn-warning' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>
                    ";
                })
                ->make(true);
        }


        return view('layouts.backend.pages.hrd.recruits.recruit', compact('data', 'profile', 'dept','users', 'users_detail', 'pendidikan', 'agama'));

    }

    public function create(Request $request){
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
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
            // 'kelurahan_ktp' => 'required',
            // 'desa_ktp' => 'required',
            // 'dusun' => 'required',
            // 'rw_ktp' => 'required',
            // 'rt_ktp' => 'required',
            'alamat_ktp' => 'required',
            'alamat_domisili' => 'required',
            // 'keterangan' => 'required',
            'nomor_telepon_1' => 'required|min:10|max:12',
            'nomor_telepon_2' => 'required|min:10|max:12',
            // Detail
            'company_name'  => 'required',
            'working_period_start'  => 'required',
            'working_period_end'  => 'required',
            'duties'  => 'required',
            'duties_explanation'  => 'required',
            'suppervisor' => 'required',
        ]);

        try{
            // Images
            $file = $request->file('image');
            $imageName = time().'.'.$file->getClientOriginalExtension();
            $destinationPath = public_path().'/assets/images/candidate/original';
            $file->move($destinationPath, $imageName);
            $real_path = 'assets/images/candidate/original/'.$imageName;
            $path = Temp::latest()->take(1)->first();

            $date = Carbon::parse($request->tanggal_lahir)->format('Y-m-d');
            $date2 = Carbon::parse($request->working_period_start)->format('Y-m-d');
            $date3 = Carbon::parse($request->working_period_end)->format('Y-m-d');

            $user = Recruitment::create([
                'id',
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

            RecruitmentDetail::create([
                'recruit_id' => $user->id,
                'company_name' => request('company_name'),
                'working_period_start' => $date2,
                'working_period_end' => $date3,
                'duties' => request('duties'),
                'duties_explanation' => request('duties_explanation'),
                'suppervisor' => request('suppervisor'),
            ]);

            return back()->with('success', 'Recruitment Data Created Succesfull');
        }catch (Throwable $e) {
            Report($e);

            return back()->with('warning', 'Recruitment Data already exist');
        }
    }

    public function edit(){

    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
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
            // 'kelurahan_ktp' => 'required',
            // 'desa_ktp' => 'required',
            // 'dusun' => 'required',
            // 'rw_ktp' => 'required',
            // 'rt_ktp' => 'required',
            'alamat_ktp' => 'required',
            'alamat_domisili' => 'required',
            // 'keterangan' => 'required',
            'nomor_telepon_1' => 'required|min:10|max:12',
            'nomor_telepon_2' => 'required|min:10|max:12',
            // detail
            'company_name'  => 'required',
            'working_period_start'  => 'required',
            'working_period_end'  => 'required',
            'duties'  => 'required',
            'duties_explanation'  => 'required',
            'suppervisor' => 'required',
        ]);
        try{

            if($request->image != null){
                $file = $request->file('image');
                $imageName = time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path().'/assets/images/candidate/original';
                $file->move($destinationPath, $imageName);
                $real_path = 'assets/images/candidate/original/'.$imageName;
                $path = Temp::latest()->take(1)->first();
            }

            $date_emp = Carbon::createFromFormat('d/m/Y', $request->tanggal_lahir)->format('Y-m-d');
            $tanggal_permanen = ($request->date_permanen == 1 ? null : Carbon::parse($request->date_permanen)->format('Y-m-d'));
            $path_default = 'assets/images/user/default.jpg';
            // dd($request->user_id);

            $emp = Recruitment::where('user_id',$request->user_id)->first();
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
            $emp->group_pm = $request->group_pm;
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
            $users_update->is_active = $request->is_active;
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
            $users_update->image_ktp = ($request->image == null ? null : $imageName);
            $users_update->path = ($request->image == null ? null : $path->path);
            $users_update->real_path = ($request->image == null ? null : $real_path);
            $users_update->save();


            return redirect()->route('employee.index')->with('success', 'Candidate data '.$request->name.' has been updated');

        }catch (Throwable $e) {
            Report($e);
            return back()->with('warning', 'Candidate error wrong input');
        }
    }

    public function upload(Request $request)
    {

        $folderPath = public_path('assets/images/candidate/');

        $image_parts = explode(";base64,", $request->image);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);

        $imageName = time() . '.jpg';

        $imageFullPath = $folderPath.$imageName;
        $path = substr($imageFullPath, strpos($imageFullPath, "public") + 7);

        file_put_contents($imageFullPath, $image_base64);

        // dd($imageName, $path);

        $saveFile = new Temp();
        $saveFile->name = $imageName;
        $saveFile->path = $path;
        $saveFile->save();

        return response()->json(['success'=>'Crop Image Uploaded Successfully']);
    }
}
