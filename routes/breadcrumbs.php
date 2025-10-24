<?php
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

Breadcrumbs::for('roles.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Roles', route('roles.index'));
});

Breadcrumbs::for('roles.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Roles Edit', route('roles.edit'));
});

Breadcrumbs::for('permission.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Permission', route('permission.index'));
});

Breadcrumbs::for('permission.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Permission Edit', route('permission.edit'));
});

Breadcrumbs::for('assign.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Assign Role', route('assign.index'));
});

Breadcrumbs::for('assign.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Edit Assign Role', route('assign.edit'));
});

Breadcrumbs::for('userrole.index', function (BreadcrumbTrail $trail): void {
    $trail->push('User Assign Role', route('userrole.index'));
});

Breadcrumbs::for('userrole.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Edit Assign Role', route('userrole.edit'));
});

Breadcrumbs::for('navigation.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Navigation URL', route('navigation.index'));
});

Breadcrumbs::for('navigation.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Navigation Edit URL', route('navigation.edit'));
});

Breadcrumbs::for('employee.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Employee', route('employee.index'));
});

Breadcrumbs::for('employee.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Employee Edit', route('employee.edit'));
});

Breadcrumbs::for('profile.index', function (BreadcrumbTrail $trail): void {
    $trail->push('User Profile', route('profile.index'));
});

Breadcrumbs::for('log.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Log Attandance', route('log.index'));
});

Breadcrumbs::for('schedule.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Employee Report', route('schedule.index'));
});

Breadcrumbs::for('department.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Departement', route('department.index'));
});

Breadcrumbs::for('department.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Edit Departement', route('department.edit'));
});

Breadcrumbs::for('division.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Division', route('division.index'));
});

Breadcrumbs::for('division.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Edit Division', route('division.edit'));
});

Breadcrumbs::for('section.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Section', route('section.index'));
});

Breadcrumbs::for('section.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Edit Section', route('section.edit'));
});

Breadcrumbs::for('benefit.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Benefit and Taxes', route('benefit.index'));
});

Breadcrumbs::for('benefit.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Benefit and Taxes Edit', route('benefit.edit'));
});

Breadcrumbs::for('bank.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Bank Account', route('bank.index'));
});

Breadcrumbs::for('bank.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Bank Account Edit', route('bank.edit'));
});

Breadcrumbs::for('jabatan.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Position', route('jabatan.index'));
});

Breadcrumbs::for('jabatan.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Position Edit', route('jabatan.edit'));
});

Breadcrumbs::for('training.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Training', route('training.index'));
});

Breadcrumbs::for('training.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Training Edit', route('training.edit'));
});

Breadcrumbs::for('cat.index', function (BreadcrumbTrail $trail): void {
    $trail->push('Training Category', route('cat.index'));
});

Breadcrumbs::for('cat.edit', function (BreadcrumbTrail $trail): void {
    $trail->push('Training Category Edit', route('cat.edit'));
});

Breadcrumbs::for('employee.trainemp', function ($trail): void {
    $trail->push('Employee Train', route('employee.trainemp'));
});

Breadcrumbs::for('accident.index', function ($trail): void {
    $trail->push('Accident Report', route('accident.index'));
});

Breadcrumbs::for('accident.edit', function ($trail): void {
    $trail->push('Accident Edit', route('accident.edit'));
});

Breadcrumbs::for('employee.trainemplview', function ($trail): void {
    $trail->push('Training Employee', route('employee.trainemplview', '$trn'));
});

Breadcrumbs::for('contract.index', function ($trail): void {
    $trail->push('Contract', route('contract.index', '$contract'));
});

Breadcrumbs::for('employee.trainall', function ($trail): void {
    $trail->push('Training All Employee', route('employee.trainall'));
});

Breadcrumbs::for('spl.index', function ($trail): void {
    $trail->push('Surat Perintah Lembur', route('spl.index'));
});

Breadcrumbs::for('spl.edit', function ($trail): void {
    $trail->push('Surat Perintah Lembur Edit', route('spl.edit', '$spl'));
});

Breadcrumbs::for('useraccess.index', function ($trail): void {
    $trail->push('User Access Control', route('useraccess.index'));
});

Breadcrumbs::for('useraccess.edit', function ($trail) {
    $trail->push('Edit User Access Control', route('useraccess.edit', '$emp'));
});

Breadcrumbs::for('spl.splall', function ($trail) {
    $trail->push('Surat Perintah Lembur All', route('spl.splall'));
});

Breadcrumbs::for('payroll.index', function ($trail) {
    $trail->push('Payroll Employee', route('payroll.index', '$payroll'));
});

Breadcrumbs::for('loan.index', function ($trail) {
    $trail->push('Loan (Pinjaman)', route('loan.index'));
});

Breadcrumbs::for('loan.detail', function ($trail) {
    $trail->push('Loan Detail (Pinjaman)', route('loan.detail', '$loan'));
});

Breadcrumbs::for('websetting.index', function ($trail) {
    $trail->push('Web Setting', route('websetting.index'));
});

Breadcrumbs::for('websetting.edit', function ($trail) {
    $trail->push('Edit Web Setting', route('websetting.edit', '$webset'));
});

Breadcrumbs::for('post.index', function ($trail) {
    $trail->push('Post Information', route('post.index'));
});

Breadcrumbs::for('costcenter.index', function ($trail) {
    $trail->push('Cost Center', route('costcenter.index'));
});

Breadcrumbs::for('report.index', function ($trail) {
    $trail->push('Report', route('report.index'));
});

Breadcrumbs::for('shift.index', function ($trail) {
    $trail->push('Shift Schedule', route('shift.index'));
});

Breadcrumbs::for('shift.edit', function ($trail) {
    $trail->push('Shift Schedule Edit', route('shift.edit', '$shift'));
});

Breadcrumbs::for('file.index', function ($trail) {
    $trail->push('Log Upload', route('file.index'));
});

Breadcrumbs::for('spl.spldept', function ($trail) {
    $trail->push('SPL Status', route('spl.spldept'));
});

Breadcrumbs::for('recruit.index', function ($trail) {
    $trail->push('Recruitment Employee', route('recruit.index'));
});

Breadcrumbs::for('benefit.upload', function ($trail) {
    $trail->push('Benefit Upload', route('benefit.upload'));
});

Breadcrumbs::for('working.index', function ($trail) {
    $trail->push('Working Calender', route('working.index'));
});

Breadcrumbs::for('working.cr', function ($trail) {
    $trail->push('Working Calender Create', route('working.cr'));
});

Breadcrumbs::for('budget.index', function ($trail) {
    $trail->push('Budget', route('budget.index'));
});

Breadcrumbs::for('budget.total', function ($trail) {
    $trail->push('Budget Total', route('budget.total'));
});

Breadcrumbs::for('spl.update', function ($trail) {
    $trail->push('SPL Update', route('spl.update', '$spl'));
});

Breadcrumbs::for('working.edit', function ($trail) {
    $trail->push('Working Calender Edit', route('working.edit', '$working'));
});

Breadcrumbs::for('working.empschedit', function ($trail) {
    $trail->push('Employee Schedule Off', route('working.empschedit', '$empsch'));
});

Breadcrumbs::for('working.empindex', function ($trail) {
    $trail->push('Working Employee Calendar', route('working.empindex'));
});

Breadcrumbs::for('manual.index', function ($trail) {
    $trail->push('Manual Deduction And Benefits', route('manual.index'));
});

Breadcrumbs::for('budget.edit', function ($trail) {
    $trail->push('Edit Budget', route('budget.edit', '$budget'));
});

Breadcrumbs::for('period.index', function ($trail) {
    $trail->push('Period Sallary', route('period.index'));
});

Breadcrumbs::for('period.edit', function ($trail) {
    $trail->push('Period Edit', route('period.edit', '$period'));
});

Breadcrumbs::for('finger.index', function ($trail) {
    $trail->push('Finger Setting', route('finger.index'));
});

Breadcrumbs::for('finger.edit', function ($trail) {
    $trail->push('Finger Edit', route('finger.edit', '$finger'));
});

Breadcrumbs::for('finger.remove', function ($trail) {
    $trail->push('Finger Data Remove', route('finger.remove', '$finger'));
});

Breadcrumbs::for('finger.removeuser', function ($trail) {
    $trail->push('Remove Finger', route('finger.removeuser', ['$id', '$finger']));
});

Breadcrumbs::for('finger.createuser', function ($trail) {
    $trail->push('Create User', route('finger.createuser', '$finger'));
});

Breadcrumbs::for('finger.createnew', function ($trail) {
    $trail->push('Create User', route('finger.createnew'));
});

Breadcrumbs::for('contract.all', function ($trail) {
    $trail->push('Contract All', route('contract.all'));
});

Breadcrumbs::for('reportdivision.index', function ($trail) {
    $trail->push('Report Weekly', route('reportdivision.index'));
});

Breadcrumbs::for('reportdivall.index', function ($trail) {
    $trail->push('Report All', route('reportdivall.index'));
});