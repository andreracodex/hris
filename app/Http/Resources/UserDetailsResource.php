<?php

namespace App\Http\Resources;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    { 
        $isi_detail = Employee::select('employees.fingerprint_id', 
                                        'employees.nik',
                                        'users.name',
                                        'users.tempat_lahir',
                                        'users.tanggal_lahir',
                                        'users.email', 
                                        'users.path', 
                                        'users.real_path',
                                        'users.alamat_ktp',
                                        'users.alamat_domisili',
                                        'users.nomor_telepon_1',
                                        'users.nomor_telepon_2',
                                        'departments.nama_department',
                                        'divisions.nama_divisions')
                                ->leftJoin('users', 'users.id', '=', 'employees.user_id')
                                ->leftJoin('departments', 'departments.id', '=', 'employees.fk_department_id')
                                ->leftJoin('divisions', 'divisions.id', '=', 'employees.fk_divisi')
                                ->where('employees.fingerprint_id', $request->employee->fingerprint_id)->first();

        return [
            'fingerprint' => $this->fingerprint_id,
            'nik' => $this->nik,
            'name' => $isi_detail->name,
            'ttl' => $isi_detail->tempat_lahir.", ". Carbon::parse($isi_detail->tanggal_lahir)->format("d F Y") ,
            'email' => $isi_detail->email,
            'path' => $isi_detail->path,
            'department' => $isi_detail->nama_department,
            'divisi' => $isi_detail->nama_divisions,
            'alamat' => $isi_detail->alamat_ktp,
            'domisili' => $isi_detail->alamat_domisili,
            'telepon' => $isi_detail->nomor_telepon_1,
            'hp' => $isi_detail->nomor_telepon_2,
        ];
    }
}
