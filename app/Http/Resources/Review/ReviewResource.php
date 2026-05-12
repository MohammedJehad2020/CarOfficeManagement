<?php

namespace App\Http\Resources\Review;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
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
            'order_id'=> $this->order_id ? $this->order_id : 0,
            'customer_id'=> $this->customer_id ? $this->customer_id : 0,
            'driver_id'=> $this->driver_id ? $this->driver_id : 0,
            'office_id'=> $this->office_id ? $this->office_id : 0,
            'rate'=> $this->rate ? $this->rate : 0,

        ];
    }
}
