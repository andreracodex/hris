<?php

namespace App\Http\Resources;

use App\Models\Employee;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\JsonResource;

class ImagesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {       
            
            $isi_detail = Employee::select('employees.nik',
                                            'users.email', 
                                            'users.path', 
                                            'users.real_path')
                                    ->leftJoin('users', 'users.id', '=', 'employees.user_id')
                                    ->where('employees.nik', $request->image->nik)->firstOrFail();
            
            if (($isi_detail->nik) instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                dd('model not found');
            }
            return [
                'nik' => $this->nik,
                'email' => $isi_detail->email,
                'path' => $isi_detail->path,
                'real_path' => $isi_detail->real_path,
            ];
        
    }
}
