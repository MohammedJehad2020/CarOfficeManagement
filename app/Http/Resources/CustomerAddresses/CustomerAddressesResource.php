<?php

namespace App\Http\Resources\CustomerAddresses;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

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
            'customer_id'=>$this->customer_id ? $this->customer_id : 0,
            'title'=>$this->title ? $this->title : '',
            'address'=>$this->address ? $this->address : '',
            'location_lon'=>$this->location_lon ? $this->location_lon : '',
            'location_lat'=>$this->location_lat ? $this->location_lat : '',
            'created_at' => App::getLocale() == 'ar' ? arabicDateTime($this->created_at->timestamp) : $this->created_at->format('Y M d H:i a'),
        ];
    }
}
