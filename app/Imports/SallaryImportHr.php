<?php

namespace App\Imports;

use App\Models\Benefits;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SallaryImportHr implements ToCollection, WithHeadingRow
{

    public function collection(Collection $rows)
    {
        //  0 => ID	
        //  1 => FK_Pegawai	
        //  2 => Status_Payment	
        //  3 => FK_Bank	
        //  4 => NIK	
        //  5 => Name	
        //  6 => Department	
        //  7 => Division	
        //  8 => Nomor_Rekening	
        //  9 => Nomor_NPWP
        //  10 => NPWP_Status
        //  11 => BPJS Kesehatan	
        //  12 => BPJS Status	
        //  13 => BPJS Date Register	
        //  14 => BPJSTK (Jamsostek)	
        //  15 => BPJSTK Status	
        //  16 => BPJSTK Date Register	
        //  17 => Tabungan Koperasi	
        //  18 => is_active
     

        foreach ($rows as $row)
        {
            $student = Benefits::where('fk_pegawai', '=', $row['fk_pegawai'])->where('is_active', 1)->first();
            $student->nomor_rekening = $row['nomor_rekening'];
            $student->nomor_npwp = $row['nomor_npwp'];
            $student->npwp_status = $row['npwp_status'];
            $student->bpjs = $row['bpjs_kesehatan'];
            $student->bpjs_stat = $row['bpjs_status'];
            $student->bpjs_date = $row['bpjs_date_register'];
            $student->jamsostek = $row['bpjstk_jamsostek'];
            $student->jamsostek_stat = $row['bpjstk_status'];
            $student->jamsostek_date = $row['bpjstk_date_register'];
            $student->tabungan_koperasi = $row['tabungan_koperasi'];
            $student->is_active = $row['karyawan_aktif'];
            $student->save();
        }
    }

    public function headingRow(): int
    {
        return 1;
    }
}
