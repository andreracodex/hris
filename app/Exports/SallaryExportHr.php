<?php

namespace App\Exports;

use App\Models\Benefits;
use Illuminate\Support\Facades\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SallaryExportHr implements FromQuery, WithHeadings
{
    use Exportable;


    public function query()
    {
        return Benefits::select(
                            'employee_benefits.id',
                            'employee_benefits.fk_pegawai',
                            'employee_benefits.fk_status_payment',
                            'employee_benefits.fk_bank',
                            'employees.nik',
                            'users.name',
                            'departments.nama_department',
                            'divisions.nama_divisions',
                            'employee_benefits.fk_pegawai',
                            'employee_benefits.nomor_rekening',
                            'employee_benefits.nomor_npwp',
                            'employee_benefits.npwp_status',
                            'employee_benefits.bpjs', // kesehatan
                            'employee_benefits.bpjs_stat', // kesehatan
                            'employee_benefits.bpjs_date', // kesehatan date
                            'employee_benefits.jamsostek', // BPJSTK
                            'employee_benefits.jamsostek_stat', // BPJSTK status
                            'employee_benefits.jamsostek_date', // BPJSTK
                            'employee_benefits.tabungan_koperasi', // BPJSTK
                            'employee_benefits.is_active',
                        )
                        ->join('employees', 'employees.user_id', '=', 'employee_benefits.fk_pegawai')
                        ->join('users', 'users.id', '=', 'employees.user_id')
                        ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                        ->leftJoin('divisions', 'divisions.id', '=', 'employees.fk_divisi')
                        ->where('employee_benefits.is_active', '=', 1)
                        ->where('employees.is_active', '=', 1);
    }

    public function headings(): array
    {
        return [
            'ID',
            'FK_Pegawai',
            'Status_Payment',
            'FK_Bank',
            'NIK',
            'Name',
            'Department',
            'Division',
            'Nomor_Rekening',
            'Nomor_NPWP',
            'NPWP_Status',
            'BPJS_Kesehatan',
            'BPJS_Status',
            'BPJS_Date_Register',
            'BPJSTK_Jamsostek', 
            'BPJSTK_Status', 
            'BPJSTK_Date_Register', 
            'Tabungan_Koperasi',
            'Karyawan_Aktif',
        ];
    }
}