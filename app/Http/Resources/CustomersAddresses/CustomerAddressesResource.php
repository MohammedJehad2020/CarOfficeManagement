<?php

namespace App\Http\Resources\CustomersAddresses;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerAddressesResource extends JsonResource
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
            'title'=>$this->title ? $this->title : '',
            'address'=>$this->address ? $this->address : '',
            'city'=>$this->city_id ? $this?->city?->name : '',
            'location_lon'=>$this->location_lon ? $this->location_lon : '',
            'location_lat'=>$this->location_lat ? $this->location_lat : '',
        ];
    }
}
