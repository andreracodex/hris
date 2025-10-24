<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Att extends Model
{
    use HasFactory;

    protected $table= 'personallog';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'TerminalID',
        'FingerPrintID',
        'DateLog',
        'TimeLog',
        'VerifyMode',
        'FunctionKey',
        'Edited',
        'UserName',
        'FlagAbsence',
        'DateTime',
        'EmployeeStatus',
        'FunctionKeyEdited',
        'PersonalLogStatus',
    ];
}
