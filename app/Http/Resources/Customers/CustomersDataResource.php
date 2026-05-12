<?php

namespace App\Http\Resources\Customers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class CustomersDataResource extends JsonResource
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
            'mobile'=>$this->mobile ? $this->mobile : '',
            'address'=>$this?->primary_address?->address ? $this?->primary_address?->address : '',
            'city_id'=>$this?->primary_address?->city_id ? $this?->primary_address?->city_id : 0,
            'status_id'=>$this->status_id ? $this->status_id : 0,
            'locaation_lon'=>$this?->primary_address?->location_lon ? $this?->primary_address?->location_lon : '',
            'locaation_lat'=>$this?->primary_address?->location_lat ? $this?->primary_address?->location_lat : '',
            'created_at' => App::getLocale() == 'ar' ? arabicDateTime($this->created_at->timestamp) : $this->created_at->format('Y M d H:i a'),
        ];
    }
}
