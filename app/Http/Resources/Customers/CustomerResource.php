<?php

namespace App\Http\Resources\Customers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
            'office_id'=>$this->office_id ? $this->office_id : 0,
            'mobile'=>$this->mobile ? $this->mobile : '',
            'status'=>$this->status ? $this->status : '',
            'image'=> $this->image ? asset('storage/uploads/customers-images/' . $this->image) : asset('/assets/media/avatars/blank.png'),
        ];
    }
}
