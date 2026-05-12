<?php

namespace App\Http\Resources\Office;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfficeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'name'=>$this->name ? $this->name : '',
            'email'=>$this->email ? $this->email : '',
            'office_logo'=>$this->logo ? asset('storage/offices/logo'.$this->logo) : '',
            'mobile'=>$this->mobile ? $this->mobile : '',
            'phone'=>$this->phone ? $this->phone : '',
            'address'=>$this->address ? $this->address : '',
            'location_lon'=>$this->location_lon ? $this->location_lon : '',
            'location_lat'=>$this->location_lat ? $this->location_lat : '',
            'owner_name'=>$this->owner_name ? $this->owner_name : '',
            'license_expire'=>$this->license_expire ? $this->license_expire : '',
            'license_image'=>$this->license_image ? asset('storage/offices/license'.$this->license_image) : '',
            'status'=>$this->status ? $this->status : 'Enabled',
        ];
    }
}
