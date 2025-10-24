<?php

namespace App\Imports;

use App\Models\Benefits;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SallaryImport implements ToCollection, WithHeadingRow
{

    public function collection(Collection $rows)
    {
        // 0 => "ID"
        // 1 => "FK_Pegawai"
        // 2 => "Status_Payment"
        // 3 => "FK_Bank"
        // 4 => "NIK"
        // 5 => "Name"
        // 6 => Department	
        // 7 => Division	
        // 8 => "Gaji_Pokok"
        // 9 => "Gaji_Tunjangan"

        // id
        // fk_pegawai
        // fk_status_payment
        // fk_bank
        // nik
        // name
        // department
        // division
        // gaji_pokok
        // gaji_tunjangan

        foreach ($rows as $row)
        {
            // dd($row);
            $student = Benefits::where('fk_pegawai', '=', $row['fk_pegawai'])->where('is_active', 1)->first();
            $student->gaji_pokok = $row['gaji_pokok'];
            $student->gaji_tunjangan = $row['gaji_tunjangan'];
            $student->uang_makan = $row['uang_makan'];
            $student->uang_transport = $row['uang_transport'];
            $student->uang_asuransi = $row['uang_asuransi'];
            $student->save();
        }
    }

    public function headingRow(): int
    {
        return 1;
    }
}
