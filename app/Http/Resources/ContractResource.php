<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ContractResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        if($this->status_kontrak==1){
            $result  = "Active";
        }else{
            $result  = "Not Active";
        };
        return [
            'name' => $this->name,
            'nik' => $this->nik,
            'status_kontrak' => $result,
            'start_contract' => Carbon::parse($this->start_contract)->format('d/M/Y'),
            'end_contract' => Carbon::parse($this->end_contract)->format('d/M/Y'),
        ];
    }
}
