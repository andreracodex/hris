<?php

namespace App\Imports;

use App\Models\LogAbsensiPegawai;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LogPegawaiImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        // 'id',
        // 'uid',
        // 'fingerprint_id',
        // 'verify_mode',
        // 'waktu_check_log',
        // 'status_check_log',
        // 'flag_log',

        foreach ($rows as $row)
        {
            $student = new LogAbsensiPegawai;
            // $student->id = $row['id'];
            $student->uid = $row['uid'];
            $student->fingerprint_id = $row['fingerprint_id'];
            $student->verify_mode = $row['verify_mode'];
            $student->waktu_check_log = $row['waktu_check_log'];
            $student->status_check_log = $row['status_check_log'];
            $student->flag_log = $row['flag'];
            $student->save();
            
        }
    }

    public function headingRow(): int
    {
        return 1;
    }
}
