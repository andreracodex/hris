<?php

use App\Http\Controllers\AccidentController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\BenefitsController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\BudgetsController;
use App\Http\Controllers\CategoryTrainingController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FingerController;
use App\Http\Controllers\GoogleSocialiteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ManualController;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\OfficialTravelController;
use App\Http\Controllers\OverheadController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\Permissions\AssignController;
use App\Http\Controllers\Permissions\RoleController;
use App\Http\Controllers\Permissions\PermissionController;
use App\Http\Controllers\Permissions\UserController;
use App\Http\Controllers\Permissions\WebSettingsController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\SplController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\WorkingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
require __DIR__.'/auth.php';
Route::get('/', [HomeController::class, 'index'])->name('frontend');

Route::get('auth/google', [GoogleSocialiteController::class, 'redirectToGoogle']);
Route::get('callback/google', [GoogleSocialiteController::class, 'handleCallback']);

Route::middleware('auth','has.role')->group(function()
{
    //Dashboard
    Route::prefix('dashboard')->group(function(){
        Route::get('', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('jadwal', [DashboardController::class, 'jadwal_kerja'])->name('dashboard.jadwal');
        Route::get('jadwaladmin', [DashboardController::class, 'jadwal_admin'])->name('dashboard.jadwaladmin');
        Route::get('listgen', [DashboardController::class, 'listgen'])->name('dashboard.listgen');
        Route::get('listtrain', [DashboardController::class, 'listtrain'])->name('dashboard.listtrain');
    });

    // Lang
    Route::prefix('lang')->group(function(){
        // Route::get('lang/home', [LangController::class, 'index']); 
        Route::get('/change', [LangController::class, 'change'])->name('change');
    });

    // Assign
    Route::prefix('assign')->group(function(){
        Route::get('', [AssignController::class, 'index'])->name('assign.index');
        Route::post('', [AssignController::class, 'store']);
        Route::get('{role}/edit', [AssignController::class, 'edit'])->name('assign.edit');
        Route::put('{role}/edit', [AssignController::class, 'update']);
    });

    // Role
    Route::prefix('roles')->group(function(){
        Route::get('', [RoleController::class, 'index'])->name('roles.index');
        Route::post('create', [RoleController::class, 'create'])->name('roles.create');
        Route::get('{role}/edit', [RoleController::class, 'edit'])->name('role.edit');
        Route::put('{role}/edit',  [RoleController::class, 'store'])->name('role.update');
        Route::get('{role}/delete', [RoleController::class, 'destroy'])->name('role.delete');
    });

    // Permission
    Route::prefix('permission')->group(function(){
        Route::get('', [PermissionController::class, 'index'])->name('permission.index');
        Route::post('create', [PermissionController::class, 'create'])->name('permission.create');
        Route::get('{permis}/edit', [PermissionController::class, 'edit'])->name('permission.edit');
        Route::put('{permis}/edit', [PermissionController::class, 'store'])->name('permission.update');
    });

    // User Access Role
    Route::prefix('role-assign')->group(function(){
        Route::get('', [UserController::class, 'index'])->name('userrole.index');
        Route::post('create', [UserController::class, 'create'])->name('userrole.create');
        Route::get('{user}/edit', [UserController::class, 'edit'])->name('userrole.edit');
        Route::put('{user}/edit', [UserController::class, 'store'])->name('userrole.update');
    });

    // User Access Account
    Route::prefix('useraccess')->group(function(){
        Route::get('', [UserController::class, 'accessindex'])->name('useraccess.index');
        Route::post('accesscreate', [UserController::class, 'accesscreate'])->name('useraccess.create');
        Route::get('{slug}/edit', [UserController::class, 'accessedit'])->name('useraccess.edit');
        Route::put('{slug}/edit', [UserController::class, 'accessstore'])->name('useraccess.update');
    });

     // Navigation
    Route::prefix('navigation')->group(function(){
        Route::get('', [NavigationController::class, 'index'])->name('navigation.index');
        Route::post('create', [NavigationController::class, 'create'])->name('navigation.create');
    });

    // Setting Web
    Route::prefix('websetting')->group(function(){
        Route::get('', [WebSettingsController::class, 'index'])->name('websetting.index');
        Route::post('create', [WebSettingsController::class, 'create'])->name('websetting.create');
        Route::get('{webset}/edit', [WebSettingsController::class, 'edit'])->name('websetting.edit');
        Route::put('{webset}/edit', [WebSettingsController::class, 'store'])->name('websetting.update');
    });

    // Finger Web
    Route::prefix('finger')->group(function(){
        Route::get('', [FingerController::class, 'index'])->name('finger.index');
        Route::post('create', [FingerController::class, 'create'])->name('finger.create');
        Route::get('{finger}/edit', [FingerController::class, 'edit'])->name('finger.edit');
        Route::put('{finger}/edit', [FingerController::class, 'store'])->name('finger.update');
        Route::get('{finger}/remove', [FingerController::class, 'remove'])->name('finger.remove');

        Route::get('{uid}/{id}/removeuser', [FingerController::class, 'removeuser'])->name('finger.removeuser');
        Route::get('{finger}/creates', [FingerController::class, 'createuser'])->name('finger.createuser');
        Route::post('createsnew', [FingerController::class, 'createnew'])->name('finger.createnew');
    });

    // User Employee
    Route::prefix('employee')->group(function(){
        Route::get('', [EmployeeController::class, 'index'])->name('employee.index');
        Route::post('create', [EmployeeController::class, 'create'])->name('employee.create');
        Route::get('{emp}/edit', [EmployeeController::class, 'edit'])->name('employee.edit');
        Route::put('{emp}/edit', [EmployeeController::class, 'store'])->name('employee.update');

        //Upload Picture
        Route::post('upload', [EmployeeController::class, 'upload'])->name('employee.upload');
        // Profile
        
        // Route::put('{emp}/profile', [EmployeeController::class, 'profileupdate'])->name('profile.update');
    });

    Route::prefix('profile')->group(function(){
        Route::get('', [EmployeeController::class, 'profile'])->name('profile.index');
        Route::put('/edit', [EmployeeController::class, 'detailstore'])->name('profile.update');
    });
    // Post
    Route::prefix('post')->group(function(){
        Route::get('', [PostController::class, 'index'])->name('post.index');
        Route::post('create', [PostController::class, 'create'])->name('post.create');
        Route::get('{post}/edit', [PostController::class, 'edit'])->name('post.edit');
        Route::put('{post}/edit', [PostController::class, 'store'])->name('post.update');
    });

    // Budget
    Route::prefix('budget')->group(function(){
        Route::get('', [BudgetsController::class, 'index'])->name('budget.index');
        Route::post('create', [BudgetsController::class, 'create'])->name('budget.create');
        Route::get('{budget}/edit', [BudgetsController::class, 'edit'])->name('budget.edit');
        Route::put('{budget}/edit', [BudgetsController::class, 'store'])->name('budget.update');
        
        Route::get('getlist', [BudgetsController::class, 'getlist'])->name('budget.getlist');
        Route::get('gettotal', [BudgetsController::class, 'gettotal'])->name('budget.total');
        Route::post('getedit', [BudgetsController::class, 'getedit'])->name('budget.editbudgetall');
    });

    // Benefit
    Route::prefix('benefit')->group(function(){
        Route::get('', [BenefitsController::class, 'index'])->name('benefit.index');
        Route::post('create', [BenefitsController::class, 'create'])->name('benefit.create');
        Route::get('{ben}/edit', [BenefitsController::class, 'edit'])->name('benefit.edit');
        Route::get('{ben}/editmanual', [BenefitsController::class, 'editmanual'])->name('benefit.editmanual');
        Route::put('{ben}/edit', [BenefitsController::class, 'store'])->name('benefit.update');

        //Upload Benefit
        Route::get('file-import-export', [BenefitsController::class, 'fileImportExport'])->name('benefit.upload');
        Route::post('file-import', [BenefitsController::class, 'fileImport'])->name('benefit.import');
        Route::post('file-import-auto', [BenefitsController::class, 'fileImportAuto'])->name('benefit.importauto');
        Route::post('file-import-hr', [BenefitsController::class, 'fileImportHr'])->name('benefit.importhr');
        Route::get('file-export/{slug}', [BenefitsController::class, 'fileExport'])->name('benefit.export');
        Route::get('file-export-auto/{slug}', [BenefitsController::class, 'fileExportAuto'])->name('benefit.exportauto');
        Route::get('file-export-hr/{slug}', [BenefitsController::class, 'fileExportHr'])->name('benefit.exporthr');
    });

     // Log
    Route::prefix('attendance')->group(function(){
        Route::get('', [LogController::class, 'index'])->name('log.index');
        Route::get('schedule', [LogController::class, 'indexnew'])->name('schedule.index');
        Route::post('edit', [LogController::class, 'edit'])->name('schedule.edit');

          //Upload Log Jika Gagal
        Route::get('file-import-export', [LogController::class, 'fileImportExport'])->name('file.index');;
        Route::post('file-import', [LogController::class, 'fileImport'])->name('file.import');
        Route::get('file-export/{slug}', [LogController::class, 'fileExport'])->name('file.export');
    });

    // Schedule Upload
    // Route::prefix('schedule')->group(function(){
    //     Route::get('', [EmployeeController::class, 'schedule'])->name('schedule.index');
    //     Route::post('store', [EmployeeController::class, 'schstore'])->name('schedule.store');
    // });

     // Working Calendar Global
    Route::prefix('working')->group(function(){
        Route::get('', [WorkingController::class, 'index'])->name('working.index');
        Route::get('showyear', [WorkingController::class, 'showyear'])->name('working.showyear');
        Route::get('showschedule', [WorkingController::class, 'showschedule'])->name('working.showschedule');
        Route::get('cr', [WorkingController::class, 'cr'])->name('working.cr');
        Route::post('create', [WorkingController::class, 'create'])->name('working.create');
        Route::get('{working}/edit', [WorkingController::class, 'edit'])->name('working.edit');
        Route::put('{working}/edit', [WorkingController::class, 'store'])->name('working.update');

        // Ajax Date
        Route::get('calender', [WorkingController::class, 'calender'])->name('working.calender');
        Route::post('working-calender', [WorkingController::class, 'ajax'])->name('working.ajax');
    });

    // Working Employee
    Route::prefix('empsch')->group(function(){
        Route::get('empindex', [WorkingController::class, 'empindex'])->name('working.empindex');
        Route::post('empschcreate', [WorkingController::class, 'empschcreate'])->name('working.empschcreate');
        Route::get('{empsch}/edit', [WorkingController::class, 'empschedit'])->name('working.empschedit');
        Route::put('{empsch}/edit', [WorkingController::class, 'empschstore'])->name('working.empschupdate');
        Route::get('{empsch}/delete',[WorkingController::class, 'empschdelete'])->name('working.empschdelete');
    });


    // Cost Center
    Route::prefix('cost')->group(function(){
        Route::get('', [CostCenterController::class, 'index'])->name('costcenter.index');
        Route::post('create', [CostCenterController::class, 'create'])->name('costcenter.create');
        Route::get('{cost}/edit', [CostCenterController::class, 'edit'])->name('costcenter.edit');
        Route::put('{cost}/edit', [CostCenterController::class, 'store'])->name('costcenter.update');
    });

     // Department
    Route::prefix('department')->group(function(){
        Route::get('', [DepartmentController::class, 'index'])->name('department.index');
        Route::post('create', [DepartmentController::class, 'create'])->name('department.create');
        Route::get('{dep}/edit', [DepartmentController::class, 'edit'])->name('department.edit');
        Route::put('{dep}/edit', [DepartmentController::class, 'store'])->name('department.update');
    });

    // Division
    Route::prefix('division')->group(function(){
        Route::get('', [DivisionController::class, 'index'])->name('division.index');
        Route::post('create', [DivisionController::class, 'create'])->name('division.create');
        Route::get('{div}/edit', [DivisionController::class, 'edit'])->name('division.edit');
        Route::put('{div}/edit', [DivisionController::class, 'store'])->name('division.update');
    });

     // Section
    Route::prefix('section')->group(function(){
        Route::get('', [SectionController::class, 'index'])->name('section.index');
        Route::post('create', [SectionController::class, 'create'])->name('section.create');
        Route::get('{sec}/edit', [SectionController::class, 'edit'])->name('section.edit');
        Route::put('{sec}/edit', [SectionController::class, 'store'])->name('section.update');
    });

     // Bank
    Route::prefix('bank')->group(function(){
        Route::get('', [BankController::class, 'index'])->name('bank.index');
        Route::post('create', [BankController::class, 'create'])->name('bank.create');
        Route::get('{bank}/edit', [BankController::class, 'edit'])->name('bank.edit');
        Route::put('{bank}/edit', [BankController::class, 'store'])->name('bank.update');
    });

     // Jabatan
    Route::prefix('jabatan')->group(function(){
        Route::get('', [JabatanController::class, 'index'])->name('jabatan.index');
        Route::post('create', [JabatanController::class, 'create'])->name('jabatan.create');
        Route::get('{jab}/edit', [JabatanController::class, 'edit'])->name('jabatan.edit');
        Route::put('{jab}/edit', [JabatanController::class, 'store'])->name('jabatan.update');
    });

    // Jabatan
    Route::prefix('dinas')->group(function(){
        Route::get('', [OfficialTravelController::class, 'index'])->name('dinas.index');
        Route::post('create', [OfficialTravelController::class, 'create'])->name('dinas.create');
        Route::get('{jab}/edit', [OfficialTravelController::class, 'edit'])->name('dinas.edit');
        Route::put('{jab}/edit', [OfficialTravelController::class, 'store'])->name('dinas.update');
    });
    
    // Training
    Route::prefix('training')->group(function(){
        Route::get('', [TrainingController::class, 'index'])->name('training.index');
        Route::post('create', [TrainingController::class, 'create'])->name('training.create');
        Route::get('{train}/edit', [TrainingController::class, 'edit'])->name('training.edit');
        Route::put('{train}/edit', [TrainingController::class, 'store'])->name('training.update');

    });

     //Kategori Training
    Route::prefix('cat-train')->group(function(){
        Route::get('', [CategoryTrainingController::class, 'index'])->name('cat.index');
        Route::post('create', [CategoryTrainingController::class, 'create'])->name('cat.create');
        Route::get('{cat}/edit', [CategoryTrainingController::class, 'edit'])->name('cat.edit');
        Route::put('{cat}/edit', [CategoryTrainingController::class, 'store'])->name('cat.update');
    });

    // Accident
    Route::prefix('accident')->group(function(){
        Route::get('', [AccidentController::class, 'index'])->name('accident.index');
        Route::post('create', [AccidentController::class, 'create'])->name('accident.create');
        Route::get('{acc}/edit', [AccidentController::class, 'edit'])->name('accident.edit');
        Route::put('{acc}/edit', [AccidentController::class, 'store'])->name('accident.update');
    });

     // Training Employee
    Route::prefix('trainempl')->group(function(){
        Route::get('', [EmployeeController::class, 'trainempindex'])->name('employee.trainemp');
        Route::post('create', [EmployeeController::class, 'trainemplcreate'])->name('employee.trainemplcreate');
        Route::get('{trn}/view', [EmployeeController::class, 'trainemplview'])->name('employee.trainemplview');
        Route::get('trainall', [EmployeeController::class, 'trainall'])->name('employee.trainall');
    });

    // Contract Employee
    Route::prefix('contract')->group(function(){
        Route::get('{contract}/index', [ContractController::class, 'index'])->name('contract.index');
        Route::get('/all', [ContractController::class, 'all'])->name('contract.all');
        Route::post('create', [ContractController::class, 'create'])->name('contract.create');
        Route::get('{contract}/edit', [ContractController::class, 'edit'])->name('contract.edit');
        Route::put('{contract}/edit', [ContractController::class, 'store'])->name('contract.update');
    });

    // SPL Employee
    Route::prefix('spl')->group(function(){
        Route::get('', [SplController::class, 'index'])->name('spl.index');
        Route::post('create', [SplController::class, 'create'])->name('spl.create');
        Route::get('{spl}/edit', [SplController::class, 'edit'])->name('spl.edit');
        Route::put('{spl}/edit', [SplController::class, 'store'])->name('spl.update');
        Route::get('{spl}/delete', [SplController::class, 'delete'])->name('spl.delete');
        Route::get('getlist', [SplController::class, 'getlist'])->name('spl.getlist');

        // Admin SPL
        Route::get('splall', [SplController::class, 'splall'])->name('spl.splall');
        Route::get('spldept', [SplController::class, 'spldept'])->name('spl.spldept');
        Route::post('splcreate', [SplController::class, 'splalledit'])->name('splall.edit');
        Route::post('spldeptkabag', [SplController::class, 'editspldept'])->name('splall.editspldept');
        Route::post('spldeptmanager', [SplController::class, 'editspldeptmanager'])->name('splall.editspldeptmanager');
    });

    // Payroll
    Route::prefix('payroll')->group(function(){
        Route::get('', [PayrollController::class, 'index'])->name('payroll.index');
        Route::post('create', [PayrollController::class, 'create'])->name('payroll.create');
        Route::get('{payroll}/detail', [PayrollController::class, 'detail'])->name('payroll.detail');
        // List Emp Payroll
        Route::get('getlist', [PayrollController::class, 'getlist'])->name('payroll.getlist');
    });

    // Report Payslip
    Route::prefix('report')->group(function(){
        Route::get('report', [PayrollController::class, 'getreport'])->name('report.index');
        Route::post('reportedit', [PayrollController::class, 'editreport'])->name('report.edit');
        Route::get('{payroll}/slip', [PayrollController::class, 'cetak_pdf'])->name('payroll.report');
        Route::get('slipall', [PayrollController::class, 'cetak_pdf_all'])->name('payroll.reportall');
        Route::get('{payroll}/mail', [PayrollController::class, 'cetak_kertas'])->name('payroll.mail');

        // Report Edit pak kelvin
        Route::get('{payroll}/payslip', [PayrollController::class, 'editpayslip'])->name('payroll.editpayslip');
        Route::get('file-export/{slug}', [PayrollController::class, 'fileExportBCA'])->name('payroll.export');
    });

    // Division Report
    Route::prefix('overhead')->group(function(){
        Route::get('overhead', [OverheadController::class, 'getdivision'])->name('reportdivision.index');
        Route::get('overdiv', [OverheadController::class, 'getdivall'])->name('reportdivall.index');
    });
    
    // Loan
    Route::prefix('loan')->group(function(){
        Route::get('', [PinjamanController::class, 'index'])->name('loan.index');
        Route::post('create', [PinjamanController::class, 'create'])->name('loan.create');
        Route::get('{loan}/edit', [PinjamanController::class, 'detail'])->name('loan.detail');
        Route::put('{loan}/edit', [PinjamanController::class, 'store'])->name('loan.update');
    });

    // Periode
    Route::prefix('period')->group(function(){
        Route::get('', [PayrollController::class, 'periodindex'])->name('period.index');
        Route::post('create', [PayrollController::class, 'periodcreate'])->name('period.create');
        Route::get('{period}/edit', [PayrollController::class, 'periodedit'])->name('period.edit');
        Route::put('{period}/edit', [PayrollController::class, 'periodstore'])->name('period.update');
    });

     // Manual
     Route::prefix('manual')->group(function(){
        Route::get('', [ManualController::class, 'index'])->name('manual.index');
        Route::post('create', [ManualController::class, 'create'])->name('manual.create');
        Route::get('{manual}/edit', [ManualController::class, 'edit'])->name('manual.edit');
        Route::put('{manual}/edit', [ManualController::class, 'store'])->name('manual.update');
        Route::get('{manual}/delete', [ManualController::class, 'destroy'])->name('manual.delete');
    });

     // Schedule Shift Employee
    Route::prefix('shift')->group(function(){
        Route::get('', [ShiftController::class, 'index'])->name('shift.index');
        Route::post('create', [ShiftController::class, 'create'])->name('shift.create');
        Route::get('{shift}/edit', [ShiftController::class, 'edit'])->name('shift.edit');
        Route::put('{shift}/edit', [ShiftController::class, 'store'])->name('shift.update');
    });

      // Recruitment
      Route::prefix('recruit')->group(function(){
        Route::get('', [RecruitmentController::class, 'index'])->name('recruit.index');
        Route::post('create', [RecruitmentController::class, 'create'])->name('recruit.create');
        Route::get('{recruit}/edit', [RecruitmentController::class, 'edit'])->name('recruit.edit');
        Route::put('{recruit}/edit', [RecruitmentController::class, 'store'])->name('recruit.update');

        //Upload Picture
        Route::post('upload', [RecruitmentController::class, 'upload'])->name('recruit.upload');
    });
});
