<?php

namespace App\Exports;

use App\Models\LogAbsensiPegawai;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LogPegawaiExport implements FromQuery, WithHeadings
{
    use Exportable;
    
    public function query()
    {
        return LogAbsensiPegawai::select(
                        'id',
                        'uid',
                        // 'name',
                        'fingerprint_id',
                        'verify_mode',
                        'waktu_check_log',
                        'status_check_log',
                        // 'group_check_log',
                        'flag_log',
                        
                        )
                        ->where('fingerprint_id', '=', 3)
                        ->where('uid', '!=', NULL)
                        ->whereMonth('waktu_check_log', 02);

    }

    public function headings(): array
    {
        return [
            'ID',
            'UID',
            // 'Name',
            'FingerPrint_ID',
            'Verify_Mode',
            'Waktu_Check_Log',
            'Status_Check_Log',
            // 'Group',
            'Flag',
        ];
    }
}
