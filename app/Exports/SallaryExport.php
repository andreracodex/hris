<?php

namespace App\Exports;

use App\Models\Benefits;
use Illuminate\Support\Facades\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SallaryExport implements FromQuery, WithHeadings
{
    use Exportable;

    // id
    // fk_pegawai
    // fk_status_payment
    // fk_bank
    // gaji_pokok
    // gaji_tunjangan
    // nomor_rekening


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
                            'employee_benefits.gaji_pokok',
                            'employee_benefits.gaji_tunjangan',
                            'employee_benefits.uang_makan',
                            'employee_benefits.uang_transport',
                            'employee_benefits.uang_asuransi',
                        )
                        ->join('employees', 'employees.user_id', '=', 'employee_benefits.fk_pegawai')
                        ->join('users', 'users.id', '=', 'employees.user_id')
                        ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                        ->leftJoin('divisions', 'divisions.id', '=', 'employees.fk_divisi')
                        ->where('employee_benefits.is_active', '=', 1)
                        ->where('employees.is_active', '=', 1)
                        ->where('employee_benefits.fk_status_payment', '=', 2)
                        ->orderBy('divisions.nama_divisions', 'ASC');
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
            'Gaji_Pokok',
            'Gaji_Tunjangan',
            'Uang_Makan',
            'Uang_Transport',
            'Uang_Asuransi',
        ];
    }
}