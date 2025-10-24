<?php

namespace App\Http\Resources;

use App\Models\Employee;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
                                ->where('employees.is_active', 1)->paginate(10);

        foreach ($isi_detail as $key => $proper){
            $isi['emp_data'][$key] = [
                'fingerprint' => $proper->fingerprint_id,
                'nik' => $proper->nik,
                'nama' => $proper->nama,
                'name' => $proper->name,
                'telepon' => $proper->nomor_telepon_1,
                'hp' => $proper->nomor_telepon_2,
                'email' => $proper->email,
                'path' => $proper->path,
            ];
        }
        return array_unique($isi);
    }
}
