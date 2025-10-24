<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Benefits;
use App\Models\Budgets;
use App\Models\Division;
use App\Models\Employee;
use App\Models\SplOption;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class BudgetsController extends Controller
{
    public function index(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $date_start = null;
        $buget = new Budgets();
        $spl_option = SplOption::all();
        $divisi = Division::all()->where('is_active', 1);

        $bud = Budgets::where('fk_divisi', $dept->fk_divisi)
                            ->get();


        if($request->input('division') == 0){
            $bud = $bud;
        }else{
            // dd($request->input('division'));
            $bud = $bud->where('fk_divisi', $request->input('division'));
        }
                    
        // All
        if($request->input('budget_status') == 0){
            $bud = $bud->whereNotNull('status');
        // Check
        }elseif($request->input('budget_status')== 1){
            $bud = $bud->where('status', 1);
        // Reject
        }elseif($request->input('budget_status')== 2){
            $bud = $bud->where('status', 2);
        }else{
            $bud = $bud->where('status', 3);
        }

        if ($request->ajax())
        {
            return DataTables::of($bud)
                ->addIndexColumn()
                ->editColumn('name', function (Budgets $budget) {
                    return $budget->budgetsemp->username->name;
                })
                ->editColumn('department', function (Budgets $budget) {
                    return $budget->budgetsemp->departments->nama_department;
                })
                ->editColumn('divisi', function (Budgets $budget) {
                    return $budget->budgetsemp->divisi->nama_divisions;
                })
                ->editColumn('date_budget', function (Budgets $budget) {
                    return Carbon::parse($budget->date_budget)->format('d/M/Y');
                })
                ->editColumn('hours_first', function (Budgets $budget) {
                    if($budget->hours_first == null){
                        return '-';
                    }else{
                        return $budget->hours_first;
                    }

                })
                ->editColumn('hours_two', function (Budgets $budget) {
                    if($budget->hours_two == null){
                        return '-';
                    }else{
                        return $budget->hours_two;
                    }
                })
                ->editColumn('totals', function (Budgets $budget) {
                    $total = round($budget->sum_l1+$budget->sum_l2);
                    return $total;
                })
                ->editColumn('status', function (Budgets $budget) {
                    return $budget->status;
                })
                ->editColumn('is_active', function (Budgets $budget) {
                    return $budget->is_active;
                })
                ->addColumn('action', function (Budgets $budget) {
                    if($budget->status == 1){
                        return "
                        <a href=". route('budget.edit', $budget->id) ." class='btn btn-warning btn-xs' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-pencil'></i></a>&nbsp;";
                    }else{

                    }
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.budget.budget-index')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('date_start', $date_start)
        ->with('buget', $buget)
        ->with('spl_option', $spl_option)
        ->with('divisi', $divisi)
        ;
    }

    public function create(Request $request){
        $request->validate([
            'tanggal' => 'required',
            'division_id' => 'required',
        ]);

        try{
            $tanggal = Carbon::createFromFormat('d/m/Y', $request->tanggal)->format('Y-m-d');
            $division_id = $request->division_id;

            $budget_id = (array_values(array_filter($request->budget_id)));
            $jam_pertama = (array_values(array_filter($request->jam_pertama)));
            $jam_kedua = (array_values(array_filter($request->jam_kedua)));
            $keterangan = (array_values(array_filter($request->keterangan)));
            $type_budget = $request->type_budget;

            foreach ($budget_id as $key => $input){
                if($input == null){
                    return back()->with('warning', 'Budget Employee Canot Be Empty');
                }
                $employee_id = isset($budget_id[$key]) ? $budget_id[$key] : null;
                $jam_awal = isset($jam_pertama[$key]) ? $jam_pertama[$key] : null;
                $jam_akhir = isset($jam_kedua[$key]) ? $jam_kedua[$key] : null;
                $keterangan = isset($keterangan[$key]) ? $keterangan[$key] : null;
                
                // Check L1
                if($jam_awal != null){
                    $jam_awal = $jam_awal;
                }else{
                    $jam_awal = 0;
                }

                // Check L2
                if($jam_akhir != null){
                    $jam_akhir = $jam_akhir;
                }else{
                    $jam_akhir = 0;
                }

                 // Check Budget
                $result = Budgets::where('fk_divisi', $division_id)
                                ->where('fk_pegawai', $employee_id)
                                ->whereDate('date_budget', $tanggal)
                                ->first();
                
                $ress = Benefits::where('fk_pegawai', $employee_id)->first();
                // $total_pendapatan = ($ress->gaji_pokok + $ress->gaji_tunjangan);
                if($ress->gaji_pokok == null || $ress->gaji_pokok == 0){
                    return back()->with('warning', 'Gaji Belum di isi hubungi HRD');
                }

                $total_pendapatan = ($ress->gaji_pokok);

                if($result != null){
                    return back()->with('warning', 'Already Exist Budget');
                }

                if($jam_awal != null || $jam_akhir != null){
                    
                    $budget = new Budgets();
                    $budget->fk_pegawai =  $employee_id;//add a default value here
                    $budget->fk_divisi = isset($division_id) ? $division_id : null; //add a default value here
                    $budget->date_budget = isset($tanggal) ? $tanggal : null; //add a default value here
                    
                    if($jam_awal == null){
                        $jam_awal == 0;
                    }
                    $budget->hours_first =  $jam_awal; //add a default value here
                    $budget->hours_two =  $jam_akhir; //add a default value here
                    $budget->sum_l1 = ($jam_awal * (1.5 * (1/173) * $total_pendapatan));
                    $budget->sum_l2 = ($jam_akhir * (2 * (1/173) * $total_pendapatan));
                    $budget->keterangan = isset($keterangan) ? $keterangan : null; //add a default value here
                    $budget->type_budget = isset($type_budget) ? $type_budget : null; //add a default value here
                    $budget->status = 1; //add a default value here checked
                    // dd($budget);
                    $budget->save();

                }else{
                    return back()->with('error', 'Jam Not Match');
                }
            }
            return back()->with('success', 'Budget Created Succesfull');
        }catch (Throwable $e) {
            dd($e);
            return back()->with('warning', 'Budget Canot Be Empty exist');
        }
    }

    public function store(Request $request){
        $validate = request()->validate([
            'tanggal' => 'required',
            'hours_first' => 'required',
            'hours_two' => 'required',
        ]);

        if(!$validate){
            return redirect()->route('budget.index')->with('danger', 'Budget Not Standart');
        }else{

            $budget = Budgets::find($request->id);
            
                // Gaji
                $ress = Benefits::where('fk_pegawai', $budget->fk_pegawai)->first();
                // $total_pendapatan = ($ress->gaji_pokok + $ress->gaji_tunjangan);
                $total_pendapatan = ($ress->gaji_pokok);

            $budget->hours_first = $request->hours_first;
            $budget->hours_two = $request->hours_two;
            $budget->sum_l1 = ($request->hours_first * (1.5 * (1/173) * $total_pendapatan));
            $budget->sum_l2 = ($request->hours_two * (2 * (1/173) * $total_pendapatan));
            $budget->save();

            return redirect()->route('budget.index')->with('success', 'Budget data '.$budget->id.' has been updated');
        }
    }

    public function getlist(Request $request){
        $emp_id =  Auth::user()->id;
        $res = Employee::where('user_id', $emp_id)->first();
        $data = Employee::where('is_active', '=', 1);

        if($request->input('check2')!=0){
            $data = $data->where('fk_divisi', '=', $request->input('check2'));
        }else{
            $data = $data;
        }

        // dd($data);
        if ($request->ajax()) {

            return DataTables::of($data)
            ->editColumn('budget_id', function (Employee $budgets) {
                return $budgets->user_id;
            })
            ->editColumn('nik', function (Employee $budgets) {
                return $budgets->nik;
            })
            ->editColumn('name', function (Employee $budgets) {
                return $budgets->username->name;
            })
            ->editColumn('divisi', function (Employee $budgets) {
                return $budgets->divisi->nama_divisions;
            })
            ->addColumn('jam_pertama', function (Employee $budgets) {
                $button = '<input class="form-control" id="jam_pertama_'.$budgets->user_id.'" min="0" max="8" name="jam_pertama[]" type="number" value="" data-bs-original-title="" title="">';
                return $button;
            })
            ->addColumn('jam_kedua', function (Employee $budgets) {
                $button = '<input class="form-control" id="jam_kedua_'.$budgets->user_id.'" min="0" max="8" name="jam_kedua[]" type="number" value="" data-bs-original-title="" title="">';
                return $button;
            })
            ->addColumn('ket', function (Employee $budgets) {
                $button = '<textarea class="form-control keterangan" style="width:100%;" id="keterangan_'.$budgets->user_id.'" rows="2" name="keterangan[]"></textarea>';
                return $button;
            })
            ->rawColumns([
                'budget_id',
                'date',
                'jam_pertama',
                'jam_kedua',
                'ket'
            ])
            ->make(true);
        }
    }

    public function gettotal(Request $request){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $date_start = null;
        $buget = new Budgets();

        $bud = Budgets::all();

        if($request->input('active')==null){
            $bud = $bud->whereNotNull('is_active');
        }else{
            $bud = $bud->where('is_active', $request->active);
        }
                

        if ($request->ajax())
        {
            return DataTables::of($bud)
                // ->addIndexColumn()
                ->editColumn('ID', function (Budgets $budget) {
                    return $budget->id;
                })
                ->editColumn('name', function (Budgets $budget) {
                    return $budget->budgetsemp->username->name;
                })
                ->editColumn('department', function (Budgets $budget) {
                    return $budget->budgetsemp->departments->nama_department;
                })
                ->editColumn('divisi', function (Budgets $budget) {
                    return $budget->budgetsemp->divisi->nama_divisions;
                })
                ->editColumn('date_budget', function (Budgets $budget) {
                    return Carbon::parse($budget->date_budget)->format('d/M/Y');
                })
                ->editColumn('hours_first', function (Budgets $budget) {
                    if($budget->hours_first == null){
                        return '-';
                    }else{
                        return $budget->hours_first;
                    }

                })
                ->editColumn('hours_two', function (Budgets $budget) {
                    if($budget->hours_two == null){
                        return '-';
                    }else{
                        return $budget->hours_two;
                    }
                })
                ->editColumn('totals', function (Budgets $budget) {
                    $total = round($budget->sum_l1+$budget->sum_l2);
                    return rupiah($total);
                })
                ->editColumn('state', function (Budgets $budget) {
                    return $budget->status;
                })
                ->editColumn('status', function (Budgets $budget) {
                    return $budget->status;
                })
                ->editColumn('is_active', function (Budgets $budget) {
                    return $budget->is_active;
                })
                ->make(true);
        }

        return view('layouts.backend.pages.hrd.budget.budget-total')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('date_start', $date_start)
        ->with('buget', $buget);
    }

    public function edit(Budgets $budget){
        $data = setting_web();
        $profile = user_setting();
        $dept = pegawai_detail();
        $bud = Budgets::find($budget->id);
        $date_start = Carbon::parse($bud->date_budget)->format('m/d/Y');

        return view('layouts.backend.pages.hrd.budget.budget-edit')
        ->with('data', $data)
        ->with('profile', $profile)
        ->with('dept', $dept)
        ->with('bud', $bud)
        ->with('date_start', $date_start);
    } 

    public function getedit(Request $request){
        
        $result = Budgets::find($request->ID);
        if($result != null){
            $result->status = $request->state;
            if($request->state == 2 || $request->state == 3){
                $result->is_active = 0;
            }else{
                $result->is_active = 1;
            }
            $result->save();
            return true;
        }else{
            return false;
        }
        
    }
}
