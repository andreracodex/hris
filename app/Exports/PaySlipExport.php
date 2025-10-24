<?php

namespace App\Exports;

use App\Models\PayrollGaji;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaySlipExport implements FromQuery, WithHeadings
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
        $month = date('m');
        return PayrollGaji::select(
                            'payroll_gaji.id',
                            DB::raw('(CASE WHEN payroll.slip_keterangan != NULL THEN "" ELSE CONCAT(payroll.slip_keterangan,"-", payroll_gaji.id) END) AS Transaction_ID'),
                            DB::raw('(CASE WHEN employee_benefits.fk_bank = 1 THEN "BCA" ELSE "NONE" END) AS Transfer_Type'),
                            DB::raw('(CASE WHEN employee_benefits.fk_bank = 1 THEN "" ELSE "" END) AS Beneficiary_ID'),
                            'payroll.id',
                            'employee_benefits.nomor_rekening',
                            'users.name',
                            DB::raw('(ROUND(CASE WHEN payroll_gaji.final_sallary <= 0 THEN 0 ELSE payroll_gaji.final_sallary END)) AS final_sallary'),
                            'employees.nik',
                            DB::raw('(CASE WHEN payroll_gaji.final_sallary <= 0 THEN 0 ELSE payroll.slip_keterangan END) AS remark'),
                            'users.email',
                            DB::raw('(CASE WHEN employee_benefits.fk_bank = 1 THEN "" ELSE "" END) AS Swift_Code'),
                            DB::raw('(CASE WHEN employee_benefits.fk_bank = 1 THEN 1 ELSE "" END) AS Receiver_Cust_Type'),
                            DB::raw('(CASE WHEN employee_benefits.fk_bank = 1 THEN 1 ELSE "" END) AS Receiver_Cust_Residence'),
                        )
                        ->leftJoin('payroll', 'payroll.id', '=', 'payroll_gaji.payroll_id')
                        ->leftJoin('employees', 'employees.id', '=', 'payroll_gaji.employee_id')
                        ->leftJoin('users', 'users.id', '=', 'employees.user_id')
                        ->leftJoin('employee_benefits', 'employee_benefits.fk_pegawai', '=', 'employees.user_id')
                        ->where('employee_benefits.is_active', '=', 1)
                        ->where('employees.is_active', '=', 1)
                        ->whereMonth('payroll_gaji.created_at', '=', $month);

    }

    public function headings(): array
    {
        return [
            'ID',
            'Transaction_ID',
            'Transfer_Type', // BCA, LLG, RTG
            'Beneficiary_ID', //
            'Credited_Account', // Nomor Rekening
            'Receive_Name', // Nama Penerima
            'Amount', 
            'NIP',
            'Remark',
            'Email',
            'Swift_Code',
            'Receiver_Cust_Type', // 1.Perorangan, 2.Perusahaan, 3.Pemerintah
            'Receiver_Cust_Residence', //1.Residence 2.Non Residence
        ];
    }
}